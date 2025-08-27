<?php

namespace App\Charts;

use ArielMejiaDev\LarapexCharts\DonutChart;
use ArielMejiaDev\LarapexCharts\LarapexChart;

class TagihanBulananChart
{
    protected $chart;
    protected $data = [];
    protected $labels = [];

    public function __construct(LarapexChart $chart)
    {
        $this->chart = $chart;
    }

    public function build(array $data): DonutChart
    {
        return $this->chart->donutChart()
            ->setDataLabels(true)
            ->setWidth(200)
            ->setHeight(200)
            ->setSparkline(true)
            ->setDataset($data);
    }
}
