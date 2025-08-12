<?php
// filepath: app/Services/SAWService.php

namespace App\Services;

use App\Models\Apply;
use App\Models\Kriteria;
use App\Models\ApplyCriteria;

class SAWService
{
    /**
     * Menghitung ranking SAW untuk semua vendor yang apply pada project tertentu
     */
    public function calculateRanking($projectId)
    {
        // Ambil semua apply untuk project ini
        $applies = Apply::where('project_id', $projectId)
            ->with(['vendor', 'applyCriterias.criteria'])
            ->get();

        if ($applies->isEmpty()) {
            return [];
        }

        // Ambil semua kriteria
        $criterias = Kriteria::all();

        if ($criterias->isEmpty()) {
            return [];
        }

        // Buat matrix keputusan
        $decisionMatrix = $this->buildDecisionMatrix($applies, $criterias);
        
        // Normalisasi matrix
        $normalizedMatrix = $this->normalizeMatrix($decisionMatrix, $criterias);
        
        // Hitung skor SAW
        $scores = $this->calculateSAWScores($normalizedMatrix, $criterias);
        
        // Buat ranking
        $ranking = $this->createRanking($applies, $scores);

        return $ranking;
    }

    /**
     * Membuat matrix keputusan
     */
    private function buildDecisionMatrix($applies, $criterias)
    {
        $matrix = [];
        
        foreach ($applies as $apply) {
            $row = [];
            foreach ($criterias as $criteria) {
                // Cari nilai kriteria untuk apply ini
                $applyCriteria = $apply->applyCriterias
                    ->where('criteria_id', $criteria->id)
                    ->first();
                
                $row[$criteria->id] = $applyCriteria ? $applyCriteria->nilai : 0;
            }
            $matrix[$apply->id] = $row;
        }

        return $matrix;
    }

    /**
     * Normalisasi matrix menggunakan rumus SAW
     */
    private function normalizeMatrix($decisionMatrix, $criterias)
    {
        $normalizedMatrix = [];
        
        foreach ($criterias as $criteria) {
            $criteriaValues = array_column($decisionMatrix, $criteria->id);
            
            if ($criteria->tipe === 'benefit') {
                // Untuk benefit: Rij / Max(Rij)
                $maxValue = max($criteriaValues);
                if ($maxValue > 0) {
                    foreach ($decisionMatrix as $applyId => $row) {
                        $normalizedMatrix[$applyId][$criteria->id] = $row[$criteria->id] / $maxValue;
                    }
                }
            } else {
                // Untuk cost: Min(Rij) / Rij
                $minValue = min(array_filter($criteriaValues, function($val) { return $val > 0; }));
                if ($minValue > 0) {
                    foreach ($decisionMatrix as $applyId => $row) {
                        $normalizedMatrix[$applyId][$criteria->id] = $row[$criteria->id] > 0 ? 
                            $minValue / $row[$criteria->id] : 0;
                    }
                }
            }
        }

        return $normalizedMatrix;
    }

    /**
     * Menghitung skor SAW dengan mengalikan bobot
     */
    private function calculateSAWScores($normalizedMatrix, $criterias)
    {
        $scores = [];
        
        foreach ($normalizedMatrix as $applyId => $row) {
            $score = 0;
            foreach ($criterias as $criteria) {
                $normalizedValue = $row[$criteria->id] ?? 0;
                $weight = $criteria->bobot;
                $score += $normalizedValue * $weight;
            }
            $scores[$applyId] = $score;
        }

        return $scores;
    }

    /**
     * Membuat ranking berdasarkan skor
     */
    private function createRanking($applies, $scores)
    {
        $ranking = [];
        
        foreach ($applies as $apply) {
            $ranking[] = [
                'apply_id' => $apply->id,
                'vendor_id' => $apply->vendor_id,
                'vendor_name' => $apply->vendor->nama_perusahaan,
                'user_name' => $apply->user->name,
                'score' => $scores[$apply->id] ?? 0,
                'apply' => $apply
            ];
        }

        // Urutkan berdasarkan skor tertinggi
        usort($ranking, function($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        // Tambahkan rank
        foreach ($ranking as $index => &$item) {
            $item['rank'] = $index + 1;
        }

        return $ranking;
    }

    /**
     * Get ranking dengan format yang lebih detail
     */
    public function getDetailedRanking($projectId)
    {
        $ranking = $this->calculateRanking($projectId);
        $criterias = Kriteria::all();

        foreach ($ranking as &$item) {
            $apply = $item['apply'];
            $item['criteria_values'] = [];
            
            foreach ($criterias as $criteria) {
                $applyCriteria = $apply->applyCriterias
                    ->where('criteria_id', $criteria->id)
                    ->first();
                
                $item['criteria_values'][] = [
                    'criteria_name' => $criteria->nama_kriteria,
                    'criteria_weight' => $criteria->bobot,
                    'criteria_type' => $criteria->tipe,
                    'value' => $applyCriteria ? $applyCriteria->nilai : 0
                ];
            }
        }

        return $ranking;
    }
}