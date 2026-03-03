<?php
declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../src/';

    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

namespace App\Entity {

    final class Filiere
    {
        private ?int $id;
        private string $libelle;

        public function __construct(?int $id, string $libelle)
        {
            $this->setId($id);
            $this->setLibelle($libelle);
        }

        public function getId(): ?int { return $this->id; }

        public function setId(?int $id): void
        {
            if ($id !== null && $id <= 0) {
                throw new \InvalidArgumentException("Id filière invalide.");
            }
            $this->id = $id;
        }

        public function getLibelle(): string { return $this->libelle; }

        public function setLibelle(string $libelle): void
        {
            $libelle = trim($libelle);
            if ($libelle === '') {
                throw new \InvalidArgumentException("Libellé obligatoire.");
            }
            $this->libelle = $libelle;
        }
    }

    final class Etudiant
    {
        private ?int $id;
        private string $nom;
        private string $email;
        private Filiere $filiere;

        public function __construct(?int $id, string $nom, string $email, Filiere $filiere)
        {
            $this->setId($id);
            $this->setNom($nom);
            $this->setEmail($email);
            $this->setFiliere($filiere);
        }

        public function getId(): ?int { return $this->id; }

        public function setId(?int $id): void
        {
            if ($id !== null && $id <= 0) {
                throw new \InvalidArgumentException("Id étudiant invalide.");
            }
            $this->id = $id;
        }

        public function getNom(): string { return $this->nom; }

        public function setNom(string $nom): void
        {
            $nom = trim($nom);
            if ($nom === '') {
                throw new \InvalidArgumentException("Nom obligatoire.");
            }
            $this->nom = $nom;
        }

        public function getEmail(): string { return $this->email; }

        public function setEmail(string $email): void
        {
            $email = trim($email);
            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new \InvalidArgumentException("Email invalide.");
            }
            $this->email = $email;
        }

        public function getFiliere(): Filiere { return $this->filiere; }

        public function setFiliere(Filiere $filiere): void
        {
            $this->filiere = $filiere;
        }
    }
}

namespace App\Repository {

    use App\Entity\Etudiant;

    interface RepositoryInterface
    {
        public function findAll(): array;
        public function findById(int $id);
        public function save($entity): void;
        public function delete(int $id): void;
    }

    final class FakeEtudiantRepository implements RepositoryInterface
    {
        private array $data = [];
        private int $autoIncrement = 1;

        public function findAll(): array
        {
            return array_values($this->data);
        }

        public function findById(int $id)
        {
            return $this->data[$id] ?? null;
        }

        public function save($entity): void
        {
            if (!$entity instanceof Etudiant) {
                throw new \InvalidArgumentException("Type non supporté.");
            }

            if ($entity->getId() === null) {
                $entity->setId($this->autoIncrement);
                $this->data[$this->autoIncrement] = $entity;
                $this->autoIncrement++;
            } else {
                $this->data[$entity->getId()] = $entity;
            }
        }

        public function delete(int $id): void
        {
            unset($this->data[$id]);
        }
    }
}

namespace {

    use App\Entity\Filiere;
    use App\Entity\Etudiant;
    use App\Repository\FakeEtudiantRepository;

    $repo = new FakeEtudiantRepository();
    $f1 = new Filiere(1, "Informatique");

    $e1 = new Etudiant(null, "Sara", "sara@test.com", $f1);
    $e2 = new Etudiant(null, "Youssef", "youssef@test.com", $f1);

    $repo->save($e1);
    $repo->save($e2);

    echo "Insertion:" . PHP_EOL;
    foreach ($repo->findAll() as $e) {
        echo $e->getId() . " - " . $e->getNom() . " (" . $e->getFiliere()->getLibelle() . ")" . PHP_EOL;
    }

    $e1->setNom("Sara Benali");
    $repo->save($e1);

    echo PHP_EOL . "Modification:" . PHP_EOL;
    echo $repo->findById($e1->getId())->getNom() . PHP_EOL;

    $repo->delete($e2->getId());

    echo PHP_EOL . "Suppression:" . PHP_EOL;
    foreach ($repo->findAll() as $e) {
        echo $e->getNom() . PHP_EOL;
    }
}