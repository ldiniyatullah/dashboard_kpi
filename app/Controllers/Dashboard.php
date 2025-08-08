<?php

namespace App\Controllers;
use App\Models\KpiModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $model = new KpiModel();
        $data['dashboard'] = $model->getKpiSummary();
        return view('dashboard', $data);
    }
}

?>