<?php
function getActiveMembers(PDO $pdo): array
{
    $stmt = $pdo->prepare("SELECT id, nom, prenom FROM adherent WHERE statut = 'actif' ORDER BY nom, prenom");
    $stmt->execute();
    return $stmt->fetchAll();
}

function getAvailableBooks(PDO $pdo): array
{
    $stmt = $pdo->prepare(
        "SELECT o.id, o.titre, o.auteur FROM ouvrage o
         WHERE o.nb_exemplaires > (SELECT COUNT(*) FROM pret p
                                   WHERE p.ouvrage_id = o.id AND p.date_retour_reelle IS NULL)
         ORDER BY o.titre"
    );
    $stmt->execute();
    return $stmt->fetchAll();
}

function createLoan(PDO $pdo, int $memberId, int $bookId): string
{
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("SELECT statut FROM adherent WHERE id = :id");
    $stmt->execute(['id' => $memberId]);
    if ($stmt->fetchColumn() !== 'actif') {
        $pdo->rollBack();
        return 'Adhérent introuvable ou suspendu.';
    }

    $stmt = $pdo->prepare("SELECT nb_exemplaires FROM ouvrage WHERE id = :id FOR UPDATE");
    $stmt->execute(['id' => $bookId]);
    $copies = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM pret WHERE ouvrage_id = :id AND date_retour_reelle IS NULL");
    $stmt->execute(['id' => $bookId]);
    $lent = (int) $stmt->fetchColumn();

    if ($copies === false || $lent >= (int) $copies) {
        $pdo->rollBack();
        return 'Aucun exemplaire disponible pour cet ouvrage.';
    }

    $stmt = $pdo->prepare(
        "INSERT INTO pret (adherent_id, ouvrage_id, date_sortie, date_retour_prevue)
         VALUES (:member, :book, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 21 DAY))"
    );
    $stmt->execute(['member' => $memberId, 'book' => $bookId]);

    $pdo->commit();
    return '';
}

function getCurrentLoans(PDO $pdo): array
{
    $stmt = $pdo->prepare(
        "SELECT p.id, a.nom, a.prenom, o.titre, p.date_sortie, p.date_retour_prevue,
                (p.date_retour_prevue < CURDATE()) AS en_retard
         FROM pret p
         INNER JOIN adherent a ON p.adherent_id = a.id
         INNER JOIN ouvrage o ON p.ouvrage_id = o.id
         WHERE p.date_retour_reelle IS NULL
         ORDER BY p.date_retour_prevue"
    );
    $stmt->execute();
    return $stmt->fetchAll();
}

function returnLoan(PDO $pdo, int $id): int
{
    $stmt = $pdo->prepare("UPDATE pret SET date_retour_reelle = CURDATE()
                           WHERE id = :id AND date_retour_reelle IS NULL");
    $stmt->execute(['id' => $id]);
    return $stmt->rowCount();
}