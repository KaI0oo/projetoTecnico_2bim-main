<?php
require_once "api/src/db/Database.php";
require_once "api/src/models/Aluno.php";

class AlunoDAO {
    // Roteador >> Middleware's >> Controllers >> [DAO]
    
    public function readAll(): array {
        $query = 'SELECT idAluno, nomeAluno FROM aluno ORDER BY nomeAluno ASC';
        $statement = Database::getConnection()->query($query);
        $statement->execute();
        
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function readById(int $idAluno): ?Aluno {
        $query = 'SELECT idAluno, nomeAluno FROM aluno WHERE idAluno = :id_Aluno';
        $statement = Database::getConnection()->prepare($query);
        $statement->execute([':id_Aluno' => $idAluno]);
        
        $objStdAluno = $statement->fetch(PDO::FETCH_OBJ);
        if (!$objStdAluno) {
            return null;
        }

        return (new Aluno())
            ->setIdAluno($objStdAluno->idAluno)
            ->setNomeAluno($objStdAluno->nomeAluno);
    }

    public function readByName(string $nomeAluno): ?Aluno {
        $query = 'SELECT idAluno, nomeAluno FROM aluno WHERE nomeAluno = :nomeAluno';
        $statement = Database::getConnection()->prepare($query);
        $statement->execute([':nomeAluno' => $nomeAluno]);
        
        $objStdAluno = $statement->fetch(PDO::FETCH_OBJ);
        if (!$objStdAluno) {
            return null;
        }

        return (new Aluno())
            ->setIdAluno($objStdAluno->idAluno)
            ->setNomeAluno($objStdAluno->nomeAluno);
    }

    public function create(Aluno $aluno): Aluno {
        $query = 'INSERT INTO aluno (nomeAluno) VALUES (:nomeAluno)';
        $statement = Database::getConnection()->prepare($query);
        $statement->execute([':nomeAluno' => $aluno->getNomeAluno()]);

        $aluno->setIdAluno((int)Database::getConnection()->lastInsertId());
        return $aluno;
    }

    public function update(Aluno $aluno): bool {
        $query = 'UPDATE aluno SET nomeAluno = :novoNomeAluno WHERE idAluno = :idAluno';
        $statement = Database::getConnection()->prepare($query);
        $statement->execute([
            ':novoNomeAluno' => $aluno->getNomeAluno(),
            ':idAluno' => $aluno->getIdAluno()
        ]);

        return $statement->rowCount() > 0;
    }

    public function delete(int $idAluno): bool {
        $query = 'DELETE FROM aluno WHERE idAluno = :idAluno';
        $statement = Database::getConnection()->prepare($query);
        $statement->execute([':idAluno' => $idAluno]);

        return $statement->rowCount() > 0;
    }

    /**
     * Retorna id e nome do aluno para uso em Disciplina
     */
    public function readIdAndNomeById(int $idAluno): array {
        $query = 'SELECT idAluno, nomeAluno AS nome_aluno FROM aluno WHERE idAluno = :id_Aluno';
        $statement = Database::getConnection()->prepare($query);
        $statement->execute([':id_Aluno' => $idAluno]);
        
        return $statement->fetch(PDO::FETCH_ASSOC) ?: [];
    }
}
