<?php

class FacturePDF extends FPDF {
    private $reservation;
    private $client;
    private $chambre;

    public function __construct($reservation, $client, $chambre) {
        parent::__construct('P', 'mm', 'A4');
        $this->reservation = $reservation;
        $this->client = $client;
        $this->chambre = $chambre;
    }

    public function generer() {
        $this->SetAutoPageBreak(true, 20);
        $this->AddPage();
        $this->addHeader();
        $this->addClientInformations();
        $this->addReservationDetails();
        $this->addTotal();
        $this->addFooter();

        return $this->Output('S');
    }

    private function addHeader() {
        $logo_path = realpath(__DIR__ . '/../images/logo_hotel.png');
        if ($logo_path && file_exists($logo_path)) {
            $this->Image($logo_path, 15, 10, 30);
        }

        $this->SetFont('Arial', 'B', 20);
        $this->SetTextColor(10, 15, 44);
        $this->Cell(0, 12, 'Hotel Paradise', 0, 1, 'R');
        $this->Ln(4);

        $this->SetFont('Arial', '', 10);
        $this->SetTextColor(102, 102, 102);
        $this->Cell(0, 5, '123 Avenue du Paradis, 75001 Paris', 0, 1, 'R');
        $this->Cell(0, 5, 'Tel: +33 1 23 45 67 89', 0, 1, 'R');
        $this->Cell(0, 5, 'Email: contact@hotelparadise.com', 0, 1, 'R');
        $this->Ln(8);

        $this->SetDrawColor(201, 168, 76);
        $this->SetLineWidth(0.7);
        $this->Line(15, $this->GetY(), 195, $this->GetY());
        $this->Ln(10);
    }

    private function addClientInformations() {
        $this->SetFont('Arial', 'B', 12);
        $this->SetTextColor(10, 15, 44);
        $this->Cell(0, 6, 'Facture', 0, 1);
        $this->Ln(4);

        $this->SetFont('Arial', '', 10);

        $this->Cell(95, 6, 'Client :', 0, 0);
        $this->Cell(0, 6, 'Facture n° : ' . str_pad($this->reservation['id'], 6, '0', STR_PAD_LEFT), 0, 1);
        $this->Cell(95, 6, htmlspecialchars($this->client['prenom'] . ' ' . $this->client['nom']), 0, 0);
        $this->Cell(0, 6, 'Date : ' . date('d/m/Y'), 0, 1);
        $this->Cell(95, 6, htmlspecialchars($this->client['email']), 0, 0);
        $this->Cell(0, 6, 'Statut : ' . ($this->reservation['statut'] === 'confirmee' ? 'Confirmée' : 'Terminée'), 0, 1);
        $this->Cell(95, 6, 'Tél: ' . (!empty($this->client['telephone']) ? htmlspecialchars($this->client['telephone']) : 'Non renseigné'), 0, 1);
        $this->Ln(8);
    }

    private function addReservationDetails() {
        $nuits = calculerNuits($this->reservation['date_debut'], $this->reservation['date_fin']);

        $this->SetFont('Arial', 'B', 10);
        $this->SetFillColor(10, 15, 44);
        $this->SetTextColor(255, 255, 255);
        $this->Cell(80, 8, 'Description', 1, 0, 'L', true);
        $this->Cell(30, 8, 'Arrivée', 1, 0, 'C', true);
        $this->Cell(30, 8, 'Départ', 1, 0, 'C', true);
        $this->Cell(25, 8, 'Nuits', 1, 0, 'C', true);
        $this->Cell(25, 8, 'Montant', 1, 1, 'R', true);

        $this->SetFont('Arial', '', 10);
        $this->SetTextColor(0, 0, 0);
        $this->SetFillColor(245, 240, 232);
        $this->Cell(80, 8, 'Chambre ' . $this->chambre['numero'] . ' (' . typeChambre($this->chambre['type']) . ')', 1, 0, 'L', true);
        $this->Cell(30, 8, date('d/m/Y', strtotime($this->reservation['date_debut'])), 1, 0, 'C', true);
        $this->Cell(30, 8, date('d/m/Y', strtotime($this->reservation['date_fin'])), 1, 0, 'C', true);
        $this->Cell(25, 8, $nuits, 1, 0, 'C', true);
        $this->Cell(25, 8, formatPrix($this->reservation['montant_total']), 1, 1, 'R', true);
        $this->Ln(8);
    }

    private function addTotal() {
        $this->SetFont('Arial', 'B', 12);
        $this->SetTextColor(10, 15, 44);
        $this->Cell(140, 8, 'Total TTC', 0, 0, 'R');
        $this->Cell(50, 8, formatPrix($this->reservation['montant_total']), 0, 1, 'R');
        $this->Ln(12);

        $this->SetFont('Arial', '', 9);
        $this->SetTextColor(102, 102, 102);
        $this->MultiCell(0, 5, 'Hébergement touristique - TVA non applicable (article 293 B du CGI).', 0, 'L');
        $this->MultiCell(0, 5, 'Merci pour votre confiance. Pour toute question, contactez-nous à contact@hotelparadise.com.', 0, 'L');
    }

    private function addFooter() {
        $this->SetY(-30);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(150, 150, 150);
        $this->Cell(0, 5, 'Hotel Paradise - 123 Avenue du Paradis, 75001 Paris', 0, 1, 'C');
        $this->Cell(0, 5, 'Tel: +33 1 23 45 67 89 - contact@hotelparadise.com', 0, 0, 'C');
    }
}
