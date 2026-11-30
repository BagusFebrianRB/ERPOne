<?php

namespace Database\Seeders;

use App\Modules\Foundation\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $this->createTree($this->menus());
    }

    private function createTree(array $items, ?int $parentId = null): void
    {
        foreach ($items as $index => $item) {
            $menu = Menu::updateOrCreate(
                ['parent_id' => $parentId, 'label' => $item['label']],
                [
                    'icon' => $item['icon'] ?? null,
                    'route_name' => $item['route'] ?? null,
                    'sort_order' => $index + 1,
                ]
            );

            $this->createTree($item['children'] ?? [], $menu->id);
        }
    }

    private function menus(): array
    {
        return [
            ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'dashboard'],

            ['label' => 'Pembelian', 'icon' => 'shopping-cart', 'children' => [
                ['label' => 'Master', 'children' => [
                    ['label' => 'Supplier', 'route' => 'purchasing.suppliers.index'],
                ]],
                ['label' => 'Transaksi', 'children' => [
                    ['label' => 'Purchase Request', 'route' => 'purchasing.purchase-requests.index'],
                    ['label' => 'Purchase Order', 'route' => 'purchasing.purchase-orders.index'],
                    ['label' => 'Penerimaan Barang', 'route' => 'purchasing.goods-receipts.index'],
                    ['label' => 'Tagihan Supplier', 'route' => 'purchasing.purchase-invoices.index'],
                ]],
                ['label' => 'Laporan', 'children' => [
                    ['label' => 'Laporan Pembelian', 'route' => 'purchasing.reports.purchases'],
                ]],
            ]],

            ['label' => 'Gudang', 'icon' => 'archive-box', 'children' => [
                ['label' => 'Master', 'children' => [
                    ['label' => 'Item', 'route' => 'inventory.items.index'],
                    ['label' => 'Satuan', 'route' => 'inventory.uoms.index'],
                    ['label' => 'Gudang & Rak', 'route' => 'inventory.warehouses.index'],
                ]],
                ['label' => 'Transaksi', 'children' => [
                    ['label' => 'Mutasi Gudang', 'route' => 'inventory.transfers.index'],
                    ['label' => 'Stock Opname', 'route' => 'inventory.stock-opnames.index'],
                    ['label' => 'Penyesuaian Stok', 'route' => 'inventory.adjustments.index'],
                ]],
                ['label' => 'Laporan', 'children' => [
                    ['label' => 'Kartu Stok', 'route' => 'inventory.reports.stock-card'],
                    ['label' => 'Posisi Stok', 'route' => 'inventory.reports.stock-position'],
                ]],
            ]],

            ['label' => 'Penjualan', 'icon' => 'tag', 'children' => [
                ['label' => 'Master', 'children' => [
                    ['label' => 'Customer', 'route' => 'sales.customers.index'],
                    ['label' => 'Daftar Harga', 'route' => 'sales.price-lists.index'],
                ]],
                ['label' => 'Transaksi', 'children' => [
                    ['label' => 'Sales Order', 'route' => 'sales.sales-orders.index'],
                    ['label' => 'Surat Jalan', 'route' => 'sales.delivery-orders.index'],
                    ['label' => 'Faktur Penjualan', 'route' => 'sales.sales-invoices.index'],
                ]],
                ['label' => 'Laporan', 'children' => [
                    ['label' => 'Laporan Penjualan', 'route' => 'sales.reports.sales'],
                ]],
            ]],

            ['label' => 'Keuangan', 'icon' => 'banknotes', 'children' => [
                ['label' => 'Master', 'children' => [
                    ['label' => 'Akun (COA)', 'route' => 'accounting.accounts.index'],
                    ['label' => 'Kas & Bank', 'route' => 'accounting.cash-banks.index'],
                ]],
                ['label' => 'Transaksi', 'children' => [
                    ['label' => 'Jurnal Umum', 'route' => 'accounting.journals.index'],
                    ['label' => 'Pembayaran Hutang', 'route' => 'accounting.payments.index'],
                    ['label' => 'Penerimaan Piutang', 'route' => 'accounting.receipts.index'],
                ]],
                ['label' => 'Laporan', 'children' => [
                    ['label' => 'Buku Besar', 'route' => 'accounting.reports.general-ledger'],
                    ['label' => 'Laporan Keuangan', 'route' => 'accounting.reports.financial-statements'],
                ]],
            ]],

            ['label' => 'Pengaturan', 'icon' => 'cog-6-tooth', 'children' => [
                ['label' => 'Master', 'children' => [
                    ['label' => 'Perusahaan & Cabang', 'route' => 'settings.companies.index'],
                    ['label' => 'Pengguna', 'route' => 'settings.users.index'],
                    ['label' => 'Role & Hak Akses', 'route' => 'settings.roles.index'],
                    ['label' => 'Menu', 'route' => 'settings.menus.index'],
                ]],
                ['label' => 'Konfigurasi', 'children' => [
                    ['label' => 'Penomoran Dokumen', 'route' => 'settings.document-sequences.index'],
                    ['label' => 'Aturan Approval', 'route' => 'settings.approval-rules.index'],
                    ['label' => 'Pengaturan Umum', 'route' => 'settings.general.index'],
                ]],
                ['label' => 'Laporan', 'children' => [
                    ['label' => 'Log Aktivitas', 'route' => 'settings.activity-logs.index'],
                ]],
            ]],
        ];
    }
}
