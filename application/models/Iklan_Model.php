<?php
class Iklan_Model extends CI_Model
{
    // public function get_dashboard_data($status)
    // {
    //     $status_kolom = 'status';
    //     $this->db->from('iklan');
    //     $this->db->where($status_kolom, $status);
    //     return $this->db->count_all_results();
    // }

    public function get_all_iklan()
    {
        $today = date('Y-m-d');
        $upcoming_date = date('Y-m-d', strtotime('+60 days'));
        $this->db->select('*');
        $this->db->select("
        CASE
            -- KASUS 1: Sudah Kedaluwarsa (tanggal_akhir di masa lalu)
            WHEN akhir < '$today' THEN 'tidak aktif'
            
            -- KASUS 2: Mendekati Kedaluwarsa (tanggal_akhir dalam 7 hari ke depan)
            WHEN akhir BETWEEN '$today' AND '$upcoming_date' THEN 'akan berakhir'
            
            -- KASUS 3: Masih Aman (di luar 7 hari ke depan)
            ELSE 'aktif'
        END AS status
    ", FALSE);

        $this->db->from('iklan');

        return $this->db->get()->result();
    }

    public function get_iklan_by_tol_id($tol_id)
    {
        if ($tol_id !== 'Semua') {
            $this->db->where('i.tol_id', $tol_id);
        }

        $this->db->select('i.*, dt.jalur_tol AS jalur');
        $this->db->from('iklan i');
        $this->db->join('tol dt', 'dt.id = i.tol_id', 'left');

        $query = $this->db->get();
        return $query->result();
    }

    public function get_daftar_tol()
    {
        $this->db->select('id, jalur_tol');
        $this->db->order_by('jalur_tol', 'ASC');
        $query = $this->db->get('tol');
        return $query->result();
    }

    public function insert($data)
    {
        return $this->db->insert('iklan', $data);
    }

    public function get_by_id($id)
    {
        $this->db->select('i.*, dt.jalur_tol AS daftar_jalur');
        $this->db->from('iklan i');
        $this->db->join('tol dt', 'dt.id = i.tol_id', 'left');
        $this->db->where('i.id', $id);
        $query = $this->db->get();
        return $query->row();
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('iklan', $data);
    }

    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('iklan');
    }

    public function keyword($keyword)
    {
        $this->db->select('iklan.*');
        $this->db->from('iklan');
        $this->db->like('mitra', $keyword);
        $this->db->or_like('spk', $keyword);
        $this->db->or_like('lokasi', $keyword);
        $this->db->or_like('jalur', $keyword);
        $this->db->or_like('letak', $keyword);
        $this->db->or_like('nilai_kontrak', $keyword);
        $this->db->or_like('awal', $keyword);
        $this->db->or_like('akhir', $keyword);
        $this->db->or_like('view', $keyword);
        $this->db->or_like('status', $keyword);
        $this->db->or_like('status_amandemen', $keyword);
        $this->db->or_like('keterangan', $keyword);

        return $this->db->get()->result();
    }
}
