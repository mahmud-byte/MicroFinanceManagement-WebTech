<?php

final class LoanApplicationModel
{
    public static function create(
        PDO $pdo,
        int $borrowerId,
        float $amount,
        string $purpose,
        int $termMonths
    ): int {
        $stmt = $pdo->prepare(
            "INSERT INTO loan_applications
                (borrower_id, amount, purpose, term_months)
             VALUES
                (:borrower_id, :amount, :purpose, :term_months)"
        );
        $stmt->execute([
            ":borrower_id" => $borrowerId,
            ":amount" => $amount,
            ":purpose" => $purpose,
            ":term_months" => $termMonths,
        ]);

        return (int)$pdo->lastInsertId();
    }

    public static function listForBorrower(PDO $pdo, int $borrowerId): array
    {
        $stmt = $pdo->prepare(
            "SELECT id, amount, purpose, term_months, status, created_at
             FROM loan_applications
             WHERE borrower_id = :borrower_id
             ORDER BY created_at DESC, id DESC"
        );
        $stmt->execute([":borrower_id" => $borrowerId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function searchForBorrower(
        PDO $pdo,
        int $borrowerId,
        string $search
    ): array {
        $stmt = $pdo->prepare(
            "SELECT id, amount, purpose, term_months, status, created_at
             FROM loan_applications
             WHERE borrower_id = :borrower_id
               AND (
                    CAST(id AS CHAR) LIKE :search_id
                    OR purpose LIKE :search_purpose
                    OR status LIKE :search_status
                    OR EXISTS (
                        SELECT 1
                        FROM borrowers
                        WHERE borrowers.id = loan_applications.borrower_id
                          AND borrowers.username LIKE :search_username
                    )
               )
             ORDER BY created_at DESC, id DESC"
        );
        $pattern = "%" . $search . "%";
        $stmt->execute([
            ":borrower_id" => $borrowerId,
            ":search_id" => $pattern,
            ":search_purpose" => $pattern,
            ":search_status" => $pattern,
            ":search_username" => $pattern,
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function updatePending(
        PDO $pdo,
        int $id,
        int $borrowerId,
        float $amount,
        string $purpose,
        int $termMonths
    ): bool {
        $stmt = $pdo->prepare(
            "UPDATE loan_applications
             SET amount = :amount,
                 purpose = :purpose,
                 term_months = :term_months,
                 updated_at = CURRENT_TIMESTAMP
             WHERE id = :id
               AND borrower_id = :borrower_id
               AND status = 'Pending'"
        );
        $stmt->execute([
            ":amount" => $amount,
            ":purpose" => $purpose,
            ":term_months" => $termMonths,
            ":id" => $id,
            ":borrower_id" => $borrowerId,
        ]);

        if ($stmt->rowCount() === 1) {
            return true;
        }

        $check = $pdo->prepare(
            "SELECT 1
             FROM loan_applications
             WHERE id = :id
               AND borrower_id = :borrower_id
               AND status = 'Pending'
             LIMIT 1"
        );
        $check->execute([
            ":id" => $id,
            ":borrower_id" => $borrowerId,
        ]);

        return (bool)$check->fetchColumn();
    }

    public static function deletePending(PDO $pdo, int $id, int $borrowerId): bool
    {
        $stmt = $pdo->prepare(
            "DELETE FROM loan_applications
             WHERE id = :id
               AND borrower_id = :borrower_id
               AND status = 'Pending'"
        );
        $stmt->execute([
            ":id" => $id,
            ":borrower_id" => $borrowerId,
        ]);

        return $stmt->rowCount() === 1;
    }
}
