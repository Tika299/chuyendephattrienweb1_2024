<?php
require_once 'BaseModel.php';

class UserModel extends BaseModel
{

    public function findUserById($id)
    {
        $sql = 'SELECT * FROM users WHERE id = ?';
        $stmt = $this->prepare($sql);
        $stmt->bind_param('i', $id);
        $user = $this->executeSelect($stmt);

        return $user;
    }

    public function findUser($keyword)
    {
        $keyword = '%' . $keyword . '%';
        $sql = 'SELECT * FROM users WHERE user_name LIKE ? OR user_email LIKE ?';
        $stmt = $this->prepare($sql);
        $stmt->bind_param('ss', $keyword, $keyword);
        $user = $this->executeSelect($stmt);

        return $user;
    }

    /**
     * Authentication user
     * @param $userName
     * @param $password
     * @return array
     */
    public function auth($userName, $password)
    {
        $sql = 'SELECT * FROM users WHERE name = ?';
        $stmt = $this->prepare($sql);
        if (!$stmt) {
            echo 'Prepare failed: ' . self::$_connection->error;
            exit;
        }
        $stmt->bind_param('s', $userName);
        $user = $this->executeSelect($stmt);

        // Debug
        echo '<pre>';
        echo 'SQL: ' . htmlspecialchars($sql, ENT_QUOTES, 'UTF-8') . "\n";
        echo 'Username: ' . htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') . "\n";
        echo 'Password (input): ' . htmlspecialchars($password, ENT_QUOTES, 'UTF-8') . "\n";
        var_dump($user);
        echo '</pre>';

        if ($user && password_verify($password, $user[0]['password'])) {
            return $user;
        }
        return [];
    }

    /**
     * Delete user by id
     * @param $id
     * @return bool
     */
    public function deleteUserById($id)
    {
        $sql = 'DELETE FROM users WHERE id = ?';
        $stmt = $this->prepare($sql);
        $stmt->bind_param('i', $id);
        return $this->execute($stmt);
    }

    /**
     * Update user
     * @param $input
     * @return bool
     */
    public function updateUser($input)
    {
        $sql = 'UPDATE users SET name = ?, password = ? WHERE id = ?';
        $stmt = $this->prepare($sql);
        $md5Password = md5($input['password']); // Note: MD5 is insecure
        $stmt->bind_param('ssi', $input['name'], $md5Password, $input['id']);
        return $this->execute($stmt);
    }

    /**
     * Insert user
     * @param $input
     * @return bool
     */
    public function insertUser($input)
    {
        $sql = 'INSERT INTO users (name, password) VALUES (?, ?)';
        $stmt = $this->prepare($sql);
        $md5Password = md5($input['password']); // Note: MD5 is insecure
        $stmt->bind_param('ss', $input['name'], $md5Password);
        return $this->execute($stmt);
    }

    /**
     * Search users
     * @param array $params
     * @return array
     */
    public function getUsers($params = [])
    {
        if (!empty($params['keyword'])) {
            $keyword = '%' . $params['keyword'] . '%';
            $sql = 'SELECT * FROM users WHERE name LIKE ?';
            $stmt = $this->prepare($sql);
            $stmt->bind_param('s', $keyword);
            $users = $this->executeSelect($stmt);
        } else {
            $sql = 'SELECT * FROM users';
            $stmt = $this->prepare($sql);
            $users = $this->executeSelect($stmt);
        }

        return $users;
    }
}
