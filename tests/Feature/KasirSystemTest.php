<?php

namespace Tests\Feature;

use App\Exports\DailySalesExport;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Excel as BaseExcel;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class KasirSystemTest extends TestCase
{
    use RefreshDatabase;

    private function createStudent(string $nis = '12209001', string $password = 'rahasia123'): User
    {
        return User::factory()->create([
            'name' => 'Siswa Kasir 1',
            'username' => $nis,
            'nis' => $nis,
            'email' => null,
            'role' => 'Siswa',
            'password' => Hash::make($password),
        ]);
    }

    private function createAdmin(): User
    {
        return User::factory()->create([
            'name' => 'Admin Pemasaran',
            'username' => 'admin',
            'nis' => null,
            'email' => 'admin@wikrama.sch.id',
            'role' => 'Admin',
            'password' => Hash::make('admin123'),
        ]);
    }

    public function test_login_admin_login_and_register_views_do_not_contain_prefilled_demo_accounts(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertDontSee('kasir01')
            ->assertDontSee('kasir123')
            ->assertSee('Logo.png')
            ->assertSee('Masukkan NIS sekolah')
            ->assertSee('Daftar dengan NIS Sekolah');

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Login Khusus Admin')
            ->assertSee('Logo.png')
            ->assertSee('Masukkan username admin')
            ->assertDontSee('NIS Sekolah</label>')
            ->assertDontSee('admin123');

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Logo.png')
            ->assertSee('Masukkan NIS sekolah')
            ->assertSee('Registrasi Akun Siswa')
            ->assertDontSee('kasir01');
    }

    public function test_student_cannot_login_at_admin_portal_and_admin_uses_dedicated_portal(): void
    {
        $this->createStudent('12209099', 'siswa123');
        $admin = $this->createAdmin();

        // Student cannot sign in on the Admin-only login portal
        $this->post(route('admin.login.attempt'), [
            'username' => '12209099',
            'password' => 'siswa123',
        ])->assertSessionHasErrors('username');
        $this->assertGuest();

        // Admin cannot sign in on student NIS login portal
        $this->post(route('login.attempt'), [
            'username' => 'admin',
            'password' => 'admin123',
        ])->assertSessionHasErrors('username');
        $this->assertGuest();

        // Admin signs in at /admin/login without NIS
        $this->post(route('admin.login.attempt'), [
            'username' => 'admin',
            'password' => 'admin123',
        ])->assertRedirect(route('products.index'));

        $this->assertAuthenticatedAs($admin);

        $this->post(route('logout'))->assertRedirect(route('admin.login'));
    }

    public function test_student_can_register_with_school_nis_and_login(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Budi Santoso',
            'nis' => '12209123',
            'password' => 'siswa123',
            'password_confirmation' => 'siswa123',
        ]);

        $response->assertRedirect(route('kasir.index'));
        $this->assertAuthenticated();

        $student = User::query()->where('nis', '12209123')->first();
        $this->assertNotNull($student);
        $this->assertSame('Siswa', $student->role);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();

        // Login using NIS
        $this->post(route('login.attempt'), [
            'username' => '12209123',
            'password' => 'siswa123',
        ])->assertRedirect(route('kasir.index'));

        $this->assertAuthenticatedAs($student);
    }

    public function test_student_can_change_own_password_on_profile_page(): void
    {
        $student = $this->createStudent('12209005', 'sandiLama123');
        $this->actingAs($student);

        $this->get(route('profil.index'))
            ->assertOk()
            ->assertSee('Profil Siswa Kasir')
            ->assertSee('12209005');

        // Reject wrong current password
        $this->put(route('profil.password'), [
            'current_password' => 'salah123',
            'password' => 'sandiBaru456',
            'password_confirmation' => 'sandiBaru456',
        ])->assertSessionHasErrors('current_password');

        // Update with correct current password
        $this->put(route('profil.password'), [
            'current_password' => 'sandiLama123',
            'password' => 'sandiBaru456',
            'password_confirmation' => 'sandiBaru456',
        ])->assertRedirect(route('profil.index'));

        $this->post(route('logout'));

        // Verify new password works on login
        $this->post(route('login.attempt'), [
            'username' => '12209005',
            'password' => 'sandiBaru456',
        ])->assertRedirect(route('kasir.index'));
    }

    public function test_only_admin_can_manage_products_and_students_can_only_view_stock(): void
    {
        $student = $this->createStudent();
        $this->createAdmin();

        $existing = Product::query()->create([
            'nama_produk' => 'Risol Mayo',
            'kategori' => 'Makanan',
            'harga' => 5000,
            'stok' => 12,
        ]);
        // Student can view Stok Barang (read-only), but cannot add/restock/edit/delete products or open settings
        $this->actingAs($student);
        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Stok Barang')
            ->assertSee('Risol Mayo')
            ->assertDontSee('Tambah Produk');
        $this->get(route('products.create'))->assertForbidden();
        $this->get(route('products.edit', $existing))->assertForbidden();
        $this->post(route('products.store'), [
            'nama_produk' => 'Donut',
            'kategori' => 'Makanan',
            'harga' => 3500,
            'stok' => 10,
        ])->assertForbidden();
        $this->put(route('products.update', $existing), [
            'nama_produk' => 'Risol Mayo',
            'kategori' => 'Makanan',
            'harga' => 6000,
            'stok' => 12,
        ])->assertForbidden();
        $this->delete(route('products.destroy', $existing))->assertForbidden();
        $this->post(route('products.restock', $existing), ['tambah_stok' => 5])->assertForbidden();
        $this->get(route('pengaturan.index'))->assertForbidden();

        // Admin logs in via dedicated Admin portal and lands on products.index
        $this->post(route('logout'));
        $this->post(route('admin.login.attempt'), [
            'username' => 'admin',
            'password' => 'admin123',
        ])->assertRedirect(route('products.index'));

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Tambah Produk');

        // Admin restocks existing product directly
        $this->post(route('products.restock', $existing), [
            'tambah_stok' => 15,
        ])->assertRedirect(route('products.index'));
        $this->assertSame(27, $existing->fresh()->stok);

        $this->post(route('products.store'), [
            'nama_produk' => 'Mochi Matcha',
            'kategori' => 'Makanan',
            'harga' => 4500,
            'stok' => 3,
        ])->assertRedirect(route('products.index'));

        $product = Product::query()->where('nama_produk', 'Mochi Matcha')->first();
        $this->assertNotNull($product);

        $this->get(route('products.index', ['status' => 'menipis']))
            ->assertOk()
            ->assertSee('Mochi Matcha')
            ->assertSee('Menipis');

        $this->put(route('products.update', $product), [
            'nama_produk' => 'Mochi Strawberry',
            'kategori' => 'Makanan',
            'harga' => 5000,
            'stok' => 20,
        ])->assertRedirect(route('products.index'));

        $this->assertSame('Mochi Strawberry', $product->fresh()->nama_produk);

        $this->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_stock_page_shows_out_of_stock_count_and_admin_notification(): void
    {
        $admin = $this->createAdmin();
        $student = $this->createStudent();

        Product::query()->create([
            'nama_produk' => 'Risol Mayo',
            'kategori' => 'Makanan',
            'harga' => 5000,
            'stok' => 0,
        ]);
        Product::query()->create([
            'nama_produk' => 'Teh Botol',
            'kategori' => 'Minuman',
            'harga' => 4000,
            'stok' => 0,
        ]);
        Product::query()->create([
            'nama_produk' => 'Donut',
            'kategori' => 'Makanan',
            'harga' => 3500,
            'stok' => 2,
        ]);

        $this->actingAs($admin)
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('Stok Habis')
            ->assertSee('window.alert(')
            ->assertSee('2 produk stoknya habis. Segera lakukan restok.');

        $this->actingAs($student)
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('Stok Habis')
            ->assertDontSee('window.alert(');

        Product::query()->where('stok', 0)->update(['stok' => 5]);

        $this->actingAs($admin)
            ->get(route('products.index'))
            ->assertOk()
            ->assertDontSee('window.alert(');
    }

    public function test_student_cashier_can_complete_cash_checkout(): void
    {
        $student = $this->createStudent();
        $donut = Product::query()->create([
            'nama_produk' => 'Donut',
            'kategori' => 'Makanan',
            'harga' => 3500,
            'stok' => 10,
        ]);
        $kopi = Product::query()->create([
            'nama_produk' => 'Kopi',
            'kategori' => 'Minuman',
            'harga' => 5000,
            'stok' => 5,
        ]);

        $this->actingAs($student);

        $this->postJson(route('kasir.cart.add'), ['product_id' => $donut->id, 'qty' => 2])
            ->assertOk()
            ->assertJsonPath('cart.item_count', 2)
            ->assertJsonPath('cart.total', 7000);

        $this->postJson(route('kasir.cart.add'), ['product_id' => $kopi->id, 'qty' => 2])
            ->assertOk()
            ->assertJsonPath('cart.item_count', 4)
            ->assertJsonPath('cart.total', 17000);

        $this->post(route('kasir.pay'), [
            'metode_pembayaran' => 'Cash',
            'kategori_pelanggan' => 'Siswa',
            'uang_diterima' => 50000,
        ])->assertRedirect();

        $transaction = Transaction::query()->first();
        $this->assertNotNull($transaction);
        $this->assertSame(17000, (int) $transaction->total);
        $this->assertSame(33000, (int) $transaction->kembalian);
        $this->assertSame(8, $donut->fresh()->stok);
        $this->assertSame(3, $kopi->fresh()->stok);
    }

    public function test_daily_report_and_admin_settings_work(): void
    {
        $student = $this->createStudent();
        $admin = $this->createAdmin();

        $donut = Product::query()->create([
            'nama_produk' => 'Donut',
            'kategori' => 'Makanan',
            'harga' => 3500,
            'stok' => 10,
        ]);

        $this->actingAs($student);
        $this->postJson(route('kasir.cart.add'), ['product_id' => $donut->id, 'qty' => 4])->assertOk();
        $this->post(route('kasir.pay'), [
            'metode_pembayaran' => 'QRIS',
            'kategori_pelanggan' => 'Guru / Staf',
            'uang_diterima' => 0,
        ])->assertRedirect();

        $this->get(route('laporan.index'))
            ->assertOk()
            ->assertSee('Rekap Penjualan')
            ->assertSee('Donut');

        $this->get(route('laporan.export'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->assertHeader('content-disposition', 'attachment; filename=Laporan-Penjualan-' . now()->toDateString() . '.xlsx');

        $workbook = Excel::raw(new DailySalesExport(now()->toDateString()), BaseExcel::XLSX);
        $this->assertStringStartsWith('PK', $workbook);

        $this->actingAs($admin);
        $this->post(route('pengaturan.update'), [
            'nama_toko' => 'Unit Produksi BDP',
            'nama_sekolah' => 'SMK Wikrama Bogor',
            'pajak_persen' => 10,
            'ambang_stok_menipis' => 4,
            'struk_footer' => 'Terima kasih!',
            'cashier_name' => 'Admin Pemasaran',
        ])->assertRedirect(route('pengaturan.index'));

        $this->assertSame('Unit Produksi BDP', Setting::getValue('nama_toko'));
    }
}
