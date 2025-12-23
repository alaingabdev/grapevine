<?php

namespace modmore\Commerce\Reports\Charts;

class Bar extends BaseChart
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
            $bgColor = $this->getNextBackgroundColor();
            $borderColor = $this->getNextBorderColor();
            $dataset = [
                'label' => $valueHeader->getLabel(),
                'backgroundColor' => [],
                'borderColor' => [],
                'borderWidth' => 1,
                'data' => [],
            ];

            foreach ($this->rows as $row) {
                $dataset['data'][] = $row->getValue($valueHeader);
                $dataset['backgroundColor'][] = $bgColor;
                $dataset['borderColor'][] = $borderColor;
            }
            $data['datasets'][] = $dataset;
        }

        return $data;
    }

    public function getType()
    {
        return 'bar';
    }

    public function getIcon()
    {
        return 'icon-bar-chart';
    }


    public function getTypeOptions()
    {
        return [
            'title' => [
                'display' => true,
                'text' => $this->getTitle(),
            ],
            'scales' => [
                'xAxes' => [
                    [
                        'ticks' => [
                            'beginAtZero' => true,
                        ]
                    ]
                ],
                'yAxes' => [
                    [
                        'ticks' => [
                            'beginAtZero' => true,
                        ]
                    ]
                ]
            ]
        ];
    }
}
