<?php

namespace App\Controllers;
use App\Models\KpiModel;

class Kpi extends BaseController
{
    protected $kpiModel;

    public function __construct()
    {
        $this->kpiModel = new KpiModel();
    }

    public function index()
    {
        $model = new KpiModel();
        $data['kpi'] = $model->findAll();
        return view('kpi/index', $data);
    }

    public function create()
    {
        $data['kpi'] = [];
        return view('kpi/create');
    }

    public function store()
    {
        $model = new KpiModel();
        $data = [
            'tasklist' => $this->request->getPost('tasklist'),
            'kpi'      => $this->request->getPost('kpi'),
            'karyawan' => $this->request->getPost('karyawan'),
            'deadline' => $this->request->getPost('deadline'),
            'aktual'   => $this->request->getPost('aktual'),
        ];
        $model->insert($data);
        return redirect()->to(base_url('kpi'))->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $model = new KpiModel();
        $data['kpi'] = $model->find($id);
        return view('kpi/edit', $data);
    }

    public function update()
    {
        $id = $this->request->getPost('id'); // ambil id dari form POST

        $data = [
            'tasklist' => $this->request->getPost('tasklist'),
            'kpi' => $this->request->getPost('kpi'),
            'karyawan' => $this->request->getPost('karyawan'),
            'deadline' => $this->request->getPost('deadline'),
            'aktual' => $this->request->getPost('aktual'),
        ];

        $model = new \App\Models\KpiModel();
        $model->update($id, $data);

        return redirect()->to(base_url('kpi'))->with('success', 'Data KPI berhasil diupdate');
    }

    public function delete($id)
    {
        $model = new KpiModel();
        $model->delete($id);
        return redirect()->to(base_url('kpi'))->with('success', 'Data berhasil dihapus');
    }

    public function hitung()
    {
        $model = new KpiModel();
        $rawData = $model->findAll();

        $data_kpi = [];

        foreach ($rawData as $row) {
            $nama = $row['karyawan'];
            $kategori = strtolower($row['kpi']); // 'sales' atau 'report'
            
            if (!isset($data_kpi[$nama])) {
                $data_kpi[$nama] = [
                    'sales_target' => 0,
                    'sales_actual' => 0,
                    'sales_ontime' => 0,
                    'sales_late'   => 0,

                    'report_target' => 0,
                    'report_actual' => 0,
                    'report_ontime' => 0,
                    'report_late'   => 0
                ];
            }

            // Hitung target dan actual
            if ($kategori === 'sales') {
                $data_kpi[$nama]['sales_target']++;
                $data_kpi[$nama]['sales_actual']++;

                if (strtotime($row['aktual']) > strtotime($row['deadline'])) {
                    $data_kpi[$nama]['sales_late']++;
                } else {
                    $data_kpi[$nama]['sales_ontime']++;
                }
            }

            if ($kategori === 'report') {
                $data_kpi[$nama]['report_target']++;
                $data_kpi[$nama]['report_actual']++;

                if (strtotime($row['aktual']) > strtotime($row['deadline'])) {
                    $data_kpi[$nama]['report_late']++;
                } else {
                    $data_kpi[$nama]['report_ontime']++;
                }
            }
        }

        // Hitung KPI dan persentase
        $result = [];
        foreach ($data_kpi as $nama => $val) {
            $sales_pencapaian = $val['sales_target'] > 0 ? ($val['sales_actual'] / $val['sales_target']) * 100 : 0;
            $report_pencapaian = $val['report_target'] > 0 ? ($val['report_actual'] / $val['report_target']) * 100 : 0;

            $bobot_sales = 50;
            $bobot_report = 50;

            // Kurangi bobot berdasarkan late
            $late_sales_bobot = ($val['sales_late'] / max(1, $val['sales_target'])) * $bobot_sales;
            $late_report_bobot = ($val['report_late'] / max(1, $val['report_target'])) * $bobot_report;

            $total_bobot_sales = $bobot_sales - $late_sales_bobot;
            $total_bobot_report = $bobot_report - $late_report_bobot;

            // KPI total
            $kpi_total = $total_bobot_sales + $total_bobot_report;

            $result[] = [
                'nama' => $nama,

                'sales_target' => $val['sales_target'],
                'sales_actual' => $val['sales_actual'],
                'sales_pencapaian' => round($sales_pencapaian, 2),
                'bobot_sales' => $bobot_sales,
                'late_sales' => $val['sales_late'],
                'total_bobot_sales' => round($total_bobot_sales, 2),

                'report_target' => $val['report_target'],
                'report_actual' => $val['report_actual'],
                'report_pencapaian' => round($report_pencapaian, 2),
                'bobot_report' => $bobot_report,
                'late_report' => $val['report_late'],
                'total_bobot_report' => round($total_bobot_report, 2),

                'kpi_total' => round($kpi_total, 2)
            ];
        }
        return view('kpi/hitung_kpi', ['kpi' => $result]);
    }

    public function chart()
    {
        $data['chart'] = $this->kpiModel->getKpiChart();
        return view('kpi/chart', $data);
    }
    
}
