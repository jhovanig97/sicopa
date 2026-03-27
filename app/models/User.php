<?php // Gestionar usuarios
class User
{
    private $db;

    public function __construct()
    {
        $this->db = Database::conectar();// Obtener conexión
    }

    public function findByEmail($email)
    {
        // Preparar consulta
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);

        // Obtener resultado
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        // Devolver usuario
        return $usuario ? $usuario : false;
    }

    public function createUser($data)
    {
        // Preparar inserción
        $sql = "INSERT INTO users (first_name, last_name, email, password, creation_date, status) 
                VALUES (:nombre, :apellido, :email, :pass, NOW(), 1)";

        $stmt = $this->db->prepare($sql);

        // Ejecutar consulta
        return $stmt->execute([
            ':nombre' => strtoupper($data['first_name']),
            ':apellido' => strtoupper($data['last_name']),
            ':email' => $data['email'],
            ':pass' => $data['password']
        ]);
    }

    // Obtener usuario por ID
    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id_user = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Actualizar datos de perfil
    public function updateProfile($id, $data)
    {
        $campos = [
            'first_name' => strtoupper($data['first_name']),
            'last_name' => strtoupper($data['last_name'])
        ];

        if (!empty($data['password'])) {
            $campos['password'] = $data['password'];
        }

        if (!empty($data['profile_photo'])) {
            $campos['profile_photo'] = $data['profile_photo'];
        }

        $set = [];
        $params = [':id' => $id];
        foreach ($campos as $col => $val) {
            $placeholder = ':' . $col;
            $set[] = "$col = $placeholder";
            $params[$placeholder] = $val;
        }

        $sql = "UPDATE users SET " . implode(', ', $set) . " WHERE id_user = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
}
