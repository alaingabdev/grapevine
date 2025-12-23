<?php

namespace modmore\Commerce\Reports\Charts;

class Pie extends BaseChart
{
    public function getDataSets()
    {
        $data = [
            'labels' => [],
            'datasets' => [],
        ];

        foreach ($this->rows as $row) {
            $data['labels'][] = $row->getValue($this->labelHeader);
        }

        foreach ($this->valueHeader as $valueHeader) {
            $dataset = [
                'label' => $valueHeader->getLabel(),
                'backgroundColor' => [],
                'borderColor' => [],
                'borderWidth' => 1,
                'data' => [],
            ];

            foreach ($this->rows as $row) {
                $dataset['data'][] = $row->getValue($valueHeader);
                $dataset['backgroundColor'][] = $this->getNextBackgroundColor();
                $dataset['borderColor'][] = $this->getNextBorderColor();
            }
            $data['datasets'][] = $dataset;

            $this->resetColors();
        }

        return $data;
    }

    public function getType()
    {
        return 'pie';
    }

    public function getIcon()
    {
        return 'icon-pie-chart';
    }

    public function getTypeOptions()
    {
        return [
            'title' => [
                'display' => true,
                'text' => $this->getTitle(),
            ],
            'responsive' => false,
        ];
    }
}
