<?php

final class BorrowerModel
{
    public static function create(PDO $pdo, array $values, string $passwordHash): int
    {
        $sql = "INSERT INTO borrowers (
                    firstname, lastname, dob, nid, phone, email,
                    presentaddress, permanentaddress, username, password_hash,
                    occupation, income, purpose, nominee, relationship, nomineenid
                ) VALUES (
                    :firstname, :lastname, :dob, :nid, :phone, :email,
                    :presentaddress, :permanentaddress, :username, :password_hash,
                    :occupation, :income, :purpose, :nominee, :relationship, :nomineenid
                )";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ":firstname" => $values["firstname"],
            ":lastname" => $values["lastname"],
            ":dob" => $values["dob"],
            ":nid" => $values["nid"],
            ":phone" => $values["phone"],
            ":email" => $values["email"] !== "" ? $values["email"] : null,
            ":presentaddress" => $values["presentaddress"],
            ":permanentaddress" => $values["permanentaddress"],
            ":username" => $values["username"],
            ":password_hash" => $passwordHash,
            ":occupation" => $values["occupation"],
            ":income" => $values["income"],
            ":purpose" => $values["purpose"],
            ":nominee" => $values["nominee"],
            ":relationship" => $values["relationship"],
            ":nomineenid" => $values["nomineenid"],
        ]);

        return (int)$pdo->lastInsertId();
    }

    public static function findByLogin(PDO $pdo, string $identifier): ?array
    {
        $stmt = $pdo->prepare(
            "SELECT id, username, email, password_hash
             FROM borrowers
             WHERE username = :username OR email = :email
             LIMIT 1"
        );
        $stmt->execute([
            ":username" => $identifier,
            ":email" => $identifier,
        ]);
        $borrower = $stmt->fetch(PDO::FETCH_ASSOC);

        return $borrower ?: null;
    }

    public static function usernameExists(
        PDO $pdo,
        string $username,
        ?int $excludeId = null
    ): bool {
        if ($excludeId === null) {
            $stmt = $pdo->prepare(
                "SELECT 1 FROM borrowers WHERE username = :username LIMIT 1"
            );
            $stmt->execute([":username" => $username]);
        } else {
            $stmt = $pdo->prepare(
                "SELECT 1
                 FROM borrowers
                 WHERE username = :username AND id <> :id
                 LIMIT 1"
            );
            $stmt->execute([
                ":username" => $username,
                ":id" => $excludeId,
            ]);
        }

        return (bool)$stmt->fetchColumn();
    }

    public static function findById(PDO $pdo, int $id): ?array
    {
        $stmt = $pdo->prepare(
            "SELECT id, firstname, lastname, dob, nid, phone, email,
                    presentaddress, permanentaddress, username, password_hash,
                    occupation, income, purpose, nominee, relationship, nomineenid
             FROM borrowers
             WHERE id = :id
             LIMIT 1"
        );
        $stmt->execute([":id" => $id]);
        $borrower = $stmt->fetch(PDO::FETCH_ASSOC);

        return $borrower ?: null;
    }

    public static function updateProfile(PDO $pdo, int $id, array $values): void
    {
        $stmt = $pdo->prepare(
            "UPDATE borrowers
             SET firstname = :firstname,
                 lastname = :lastname,
                 dob = :dob,
                 nid = :nid,
                 phone = :phone,
                 email = :email,
                 presentaddress = :presentaddress,
                 permanentaddress = :permanentaddress,
                 username = :username,
                 occupation = :occupation,
                 income = :income,
                 purpose = :purpose,
                 nominee = :nominee,
                 relationship = :relationship,
                 nomineenid = :nomineenid
             WHERE id = :id"
        );
        $stmt->execute([
            ":firstname" => $values["firstname"],
            ":lastname" => $values["lastname"],
            ":dob" => $values["dob"],
            ":nid" => $values["nid"],
            ":phone" => $values["phone"],
            ":email" => $values["email"] !== "" ? $values["email"] : null,
            ":presentaddress" => $values["presentaddress"],
            ":permanentaddress" => $values["permanentaddress"],
            ":username" => $values["username"],
            ":occupation" => $values["occupation"],
            ":income" => $values["income"],
            ":purpose" => $values["purpose"],
            ":nominee" => $values["nominee"],
            ":relationship" => $values["relationship"],
            ":nomineenid" => $values["nomineenid"],
            ":id" => $id,
        ]);

    }

    public static function updatePassword(PDO $pdo, int $id, string $passwordHash): bool
    {
        $stmt = $pdo->prepare(
            "UPDATE borrowers SET password_hash = :password_hash WHERE id = :id"
        );
        $stmt->execute([
            ":password_hash" => $passwordHash,
            ":id" => $id,
        ]);

        return $stmt->rowCount() === 1;
    }

    public static function delete(PDO $pdo, int $id): bool
    {
        $stmt = $pdo->prepare("DELETE FROM borrowers WHERE id = :id");
        $stmt->execute([":id" => $id]);

        return $stmt->rowCount() === 1;
    }
}
