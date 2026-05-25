<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi extends CI_Controller {

    // Menampung data yang akan dilempar ke layout utama
    private $data = array();

    public function __construct()
    {
        parent::__construct();
        // Load model yang dibutuhkan
        $this->load->model('Transaksi_model');
        $this->load->model('Produk_model'); // Ditambahkan untuk mengambil produk aktif
        $this->load->library('session');
        $this->load->helper('url');

        // Set default user jika session login belum dibuat
        if (!$this->session->userdata('user_id')) {
            $this->session->set_userdata('user_id', 1);
        }
    }

    /**
     * Halaman Utama POS / Kasir
     */
    public function pos()
    {
        // Menyusun data halaman agar sinkron dengan layouts/main
        $this->data['judul_halaman'] = 'Point of Sale (POS)';
        
        // Mengambil semua produk aktif dari Produk_model
        $this->data['produk'] = $this->Produk_model->ambil_aktif();
        
        // Mengambil data keranjang dari session
        $this->data['keranjang'] = $this->session->userdata('keranjang') ?: array();
        
        // Hitung total belanja
        $this->data['total'] = 0;
        foreach ($this->data['keranjang'] as $item) {
            $this->data['total'] += $item['subtotal'];
        }

        // PERBAIKAN: Masukkan ke sistem master layout agar sidebar & navbar muncul
        $this->data['content_view'] = 'transaksi/pos';
        $this->load->view('layouts/main', $this->data);
    }

    /**
     * Otomatis dipanggil jika user mengakses base_url('transaksi')
     */
    public function index()
    {
        redirect('transaksi/pos');
    }

    /**
     * Menambahkan Item ke Keranjang Belanja
     */
    public function tambah_keranjang()
    {
        $produk_id = $this->input->post('produk_id');
        $jumlah = (int)$this->input->post('jumlah');

        if ($produk_id && $jumlah > 0) {
            $produk = $this->db->get_where('products', array('id' => $produk_id))->row();

            if ($produk) {
                // Validasi Stok
                if ($produk->stock < $jumlah) {
                    $this->session->set_flashdata('error', 'Stok tidak mencukupi! Sisa stok: ' . $produk->stock);
                    redirect('transaksi/pos');
                }

                $keranjang = $this->session->userdata('keranjang') ?: array();

                if (isset($keranjang[$produk_id])) {
                    $total_baru = $keranjang[$produk_id]['jumlah'] + $jumlah;
                    
                    if ($produk->stock < $total_baru) {
                        $this->session->set_flashdata('error', 'Total item di keranjang melebihi stok!');
                        redirect('transaksi/pos');
                    }

                    $keranjang[$produk_id]['jumlah'] = $total_baru;
                    $keranjang[$produk_id]['subtotal'] = $total_baru * $keranjang[$produk_id]['harga'];
                } else {
                    $keranjang[$produk_id] = array(
                        'produk_id'  => $produk->id,
                        'nama'       => $produk->name,
                        'harga'      => $produk->sell_price,   
                        'harga_beli' => $produk->buy_price,   
                        'jumlah'     => $jumlah,
                        'subtotal'   => $produk->sell_price * $jumlah
                    );
                }

                $this->session->set_userdata('keranjang', $keranjang);
                $this->session->set_flashdata('success', 'Produk berhasil dimasukkan ke keranjang.');
            }
        }

        redirect('transaksi/pos');
    }

    /**
     * Menghapus item dari keranjang
     */
    public function hapus_keranjang($id)
    {
        $keranjang = $this->session->userdata('keranjang') ?: array();
        if (isset($keranjang[$id])) {
            unset($keranjang[$id]);
            $this->session->set_userdata('keranjang', $keranjang);
            $this->session->set_flashdata('success', 'Item dihapus dari keranjang.');
        }
        redirect('transaksi/pos');
    }

    /**
     * Mengosongkan keranjang
     */
    public function kosongkan_keranjang()
    {
        $this->session->unset_userdata('keranjang');
        $this->session->set_flashdata('success', 'Keranjang dikosongkan.');
        redirect('transaksi/pos');
    }

    /**
     * Memproses Pembayaran
     */
    public function bayar()
    {
        $keranjang = $this->session->userdata('keranjang') ?: array();
        if (empty($keranjang)) {
            $this->session->set_flashdata('error', 'Keranjang masih kosong.');
            redirect('transaksi/pos');
        }

        $total = (float)$this->input->post('total');
        $bayar = (float)$this->input->post('bayar');
        $kembalian = $bayar - $total;

        if ($bayar < $total) {
            $this->session->set_flashdata('error', 'Uang pembayaran kurang!');
            redirect('transaksi/pos');
        }

        $user_id = $this->session->userdata('user_id');
        $transaksi_id = $this->Transaksi_model->simpan_transaksi($keranjang, $total, $bayar, $kembalian, $user_id);

        $transaksi = $this->db
        ->get_where('transactions', ['id' => $transaksi_id])
        ->row();

        $this->session->set_flashdata('invoice', $transaksi->transaction_no);

        if ($transaksi_id) {
            $this->session->unset_userdata('keranjang');
            $this->session->set_flashdata('success', 'Transaksi Berhasil!');
            redirect('transaksi/struk/' . $transaksi_id);
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan transaksi.');
            redirect('transaksi/pos');
        }
    }

    /**
     * Riwayat Transaksi
     */
    public function riwayat()
    {
        $this->data['judul_halaman'] = 'Riwayat Transaksi Penjualan';
        $this->data['transaksi'] = $this->Transaksi_model->ambil_semua();
        
        // PERBAIKAN: Dimuat ke dalam master layout
        $this->data['content_view'] = 'transaksi/riwayat';
        $this->load->view('layouts/main', $this->data);
    }

    /**
     * Cetak Struk
     */
    public function struk($id)
    {
        $data['transaksi'] = $this->Transaksi_model->ambil_berdasarkan_id($id);
        if (!$data['transaksi']) {
            show_404();
        }
        // Struk kasir biasanya dicetak polos tanpa sidebar (langsung ke thermal/kertas struk)
        $this->load->view('transaksi/struk', $data);
    }
}