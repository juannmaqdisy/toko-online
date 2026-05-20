<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_model extends CI_Model {

    // =====================================================
    // LAPORAN PENJUALAN
    // =====================================================
    public function penjualan($tanggal_awal = null, $tanggal_akhir = null)
    {
        $this->db->select('
            orders.id,
            orders.invoice,
            orders.date,
            products.name as nama_produk,
            order_items.qty,
            order_items.sell_price,
            order_items.subtotal
        ');

        $this->db->from('order_items');

        $this->db->join('orders', 'orders.id = order_items.order_id');
        $this->db->join('products', 'products.id = order_items.product_id');

        if ($tanggal_awal) {
            $this->db->where('DATE(orders.date) >=', $tanggal_awal);
        }

        if ($tanggal_akhir) {
            $this->db->where('DATE(orders.date) <=', $tanggal_akhir);
        }

        $this->db->order_by('orders.date', 'DESC');

        return $this->db->get()->result();
    }

    // =====================================================
    // LABA RUGI
    // =====================================================
    public function laba($tanggal_awal = null, $tanggal_akhir = null)
    {
        $this->db->select('
            products.name,
            order_items.qty,
            order_items.sell_price,
            products.buy_price,

            (order_items.qty * order_items.sell_price) as total_penjualan,

            (order_items.qty * products.buy_price) as total_modal,

            (
                (order_items.qty * order_items.sell_price)
                -
                (order_items.qty * products.buy_price)
            ) as laba
        ');

        $this->db->from('order_items');

        $this->db->join('orders', 'orders.id = order_items.order_id');
        $this->db->join('products', 'products.id = order_items.product_id');

        if ($tanggal_awal) {
            $this->db->where('DATE(orders.date) >=', $tanggal_awal);
        }

        if ($tanggal_akhir) {
            $this->db->where('DATE(orders.date) <=', $tanggal_akhir);
        }

        return $this->db->get()->result();
    }
}