<?php

namespace App\Models;
use CodeIgniter\Model;

class KpiModel extends Model
{
    protected $table = 'table_kpi_marketing';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['tasklist', 'kpi', 'karyawan', 'deadline', 'aktual'];

    public function getKpiRekap()
    {
        return $this->db->query("
            SELECT 
                karyawan,
                COUNT(*) AS total_task,
                SUM(CASE WHEN aktual <= deadline THEN 1 ELSE 0 END) AS ontime,
                SUM(CASE WHEN aktual > deadline THEN 1 ELSE 0 END) AS late,
                ROUND(
                    (SUM(CASE WHEN aktual <= deadline THEN 1 ELSE 0 END) / NULLIF(COUNT(*), 0)) * 100, 2
                ) AS persen_ontime,
                ROUND(
                    (SUM(CASE WHEN aktual > deadline THEN 1 ELSE 0 END) / NULLIF(COUNT(*), 0)) * 100, 2
                ) AS persen_late
            FROM {$this->table}
            GROUP BY karyawan
        ")->getResultArray();
    }

    public function getKpiChart()
    {
        return $this->getKpiRekap(); // atau bisa format lain untuk chart
    }

    public function getKpiSummary()
    {
        return $this->getKpiRekap();
    }
}
?>