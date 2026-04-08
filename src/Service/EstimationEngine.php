<?php
declare(strict_types=1);

namespace App\Service;

use App\Model\Material;
use App\Model\File;

class EstimationEngine
{
    /**
     * Calcule le coût estimé et le temps d'impression d'un projet.
     * Pour ce MVP, nous utilisons une formule basée sur la taille du fichier
     * comme approximation du volume (en attendant un parseur 3D complet).
     * 
     * @param File $file L'enregistrement du fichier uploadé
     * @param Material $material Le matériau choisi
     * @return array{cost: float, timeMin: int}
     */
    public function estimate(File $file, Material $material): array
    {
        // 1 Mo d'un fichier STL correspond *très grossièrement* à X cm3
        $sizeMB = $file->sizeBytes / (1024 * 1024);
        
        // Approximation empirique (MVP) : 1 Mo de STL ~ 5 cm3 de volume
        $estimatedVolumeCm3 = $sizeMB * 5.0; 

        // Poids = Volume * Densité (ex: 1.25 g/cm3 pour le PLA)
        $density = $material->density ?? 1.25;
        $estimatedWeightGrams = $estimatedVolumeCm3 * $density;

        // Coût Matière = Poids * Prix au gramme
        $materialCost = $estimatedWeightGrams * $material->pricePerGram;

        // Coût d'usure machine + temps (ex: 1.50€ fixes + 0.10€ par heure)
        // Mais pour l'instant on fait simple : marge x3
        $totalCost = $materialCost * 3.0;
        
        // On arrondit au centime supérieur et on met un minimum de 5€
        $finalCost = max(5.0, ceil($totalCost * 100) / 100);

        // Temps d'impression : 1 gramme = ~5 minutes en vitesse standard
        $timeMin = (int) round($estimatedWeightGrams * 5.0);

        return [
            'cost' => $finalCost,
            'timeMin' => $timeMin
        ];
    }
}
