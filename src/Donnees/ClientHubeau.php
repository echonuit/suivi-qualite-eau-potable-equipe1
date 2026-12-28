<?php

declare(strict_types=1);

namespace EauPotable\Donnees;

use RuntimeException;

final class ClientHubeau
{
    /**
     * @return array<string, mixed>
     */
    public function apiRequest(string $adresse): array
    {
        $ch = curl_init($adresse);
        if ($ch === false) {
            throw new RuntimeException("Erreur l'url passé en paramètre n'est pas valide.");
        } else {
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);

            $response = curl_exec($ch);
            if (!is_string($response)) {
                throw new RuntimeException("Erreur : " . curl_error($ch));
            } else {
                $codeHTTP = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
                if ($codeHTTP < 200 || $codeHTTP >= 300) {
                    throw new RuntimeException("Erreur : " . $codeHTTP);
                } else {
                    $donnee = json_decode($response, true);

                    if (!is_array($donnee)) {
                        throw new RuntimeException("Erreur : les donnees ne sont pas en forme de tableau.");
                    } else {
                        return $donnee;
                    }
                }
            }
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function parcourir(string $adresse): array
    {
        $tab = [];
        $currentPage = $adresse;
        while ($currentPage !== null) {
            $response = $this -> apiRequest($currentPage);
            $tab = array_merge($tab, $response['data']);
            if (is_string($response['next'])) {
                $currentPage = $response['next'];
                $fix = str_replace('http://', 'https://', $currentPage);
                $currentPage = $fix;
            } else {
                $currentPage = null;
            }
        }
        return array_values($tab);
    }
}
