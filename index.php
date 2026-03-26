<?php
// 1. Membuat Class untuk memproses data (Nilai Tambah)
class UserData {
    public $firstname;
    public $lastname;
    public $phone;
    public $address;


    public function __construct($fn, $ln, $ph, $addr) {
        $this->firstname = htmlspecialchars($fn);
        $this->lastname = htmlspecialchars($ln);
        $this->phone = htmlspecialchars($ph);
        $this->address = htmlspecialchars($addr);
    }

    public function displaySummary() {
        return "
            <div style='margin-top: 20px; font-family: sans-serif;'>
                <p>Hi, my name is <b>{$this->firstname} {$this->lastname}</b></p>
                <p>Phone Number : {$this->phone}</p>
                <p>Address : {$this->address}</p>
                <a href=''>Reset</a>
            </div>
        ";
    }
}

$output = "";

// 2. Logika ketika tombol Submit diklik
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = new UserData($_POST['firstname'], $_POST['lastname'], $_POST['phone'], $_POST['address']);
    $output = $user->displaySummary();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Sederhana PHP</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; padding-top: 50px; }
        .container { width: 500px; }
        input, textarea { width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        textarea { height: 100px; }
        .btn-submit { background-color: #4A90E2; color: white; border: none; padding: 10px 25px; border-radius: 20px; cursor: pointer; display: block; margin: 0 auto; }
        .btn-submit:hover { background-color: #357ABD; }
    </style>
</head>
<body>

<div class="container">
    <form method="POST" action="">
        <input type="text" name="firstname" placeholder="Firstname" required>
        <input type="text" name="lastname" placeholder="Lastname" required>
        <input type="text" name="phone" placeholder="Phone Number" required>
        <textarea name="address" placeholder="Address" required></textarea>
        
        <button type="submit" class="btn-submit">Submit</button>
    </form>

    <?php echo $output; ?>
</div>

</body>
</html>