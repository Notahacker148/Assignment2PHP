<?php
require 'Pizza_db.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

//echo "File reached";

class FormSubmission {

    /* Dont want the connection being leaked outside of the db file, so it's private, honestly not sure if this is redundant
    or not, to be transparent */
    private $conn;

    public function __construct() {
        $db = new Pizza_db();
        $this->conn = $db->getConnection();
//        echo "FormSubmission reached";
    }

    /* Hour 2: This down here had me in a strangle hold, I had the letters wrong on one, but my brain kept auto correcting
    and a few hours in, you stop noticing things, tremendously annoying, but very gratifying to have work in the end,
    the submit here effectively creates the actual data from the stuff sent from the index, into something to be sent
    to the databse , the logic for the array implode thing, i think I understand to some extent, but if asked at random
    to do it, I think I'd fail, but it effectively is just turning the array into a string that can be input into
    the database*/
    public function submit() {
        $name = $_POST['Name'];
        $phone = $_POST['Phone#'];
        $size = $_POST['Size'];
        $crust = $_POST['Crust'];
        $toppings = isset($_POST['toppings']) ? implode(", ", $_POST['toppings']) : '';

        $sql = "INSERT INTO pizza_db.pizza_orders (Name, Phone, Size, Crust, Toppings)
                VALUES (:name, :phone, :size, :crust, :toppings)";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':phone' => $phone,
            ':size' => $size,
            ':crust' => $crust,
            ':toppings' => $toppings
        ]);
//        echo "Submit complete";
        header("location: Thankyou.html");
        exit();
    }

}

/* Hour 4: I could cry, my missing link was there, I've been using the Echo to debug and find issues, but it always just gave me the first one
and then, after excessive rock chewing, and looking through as much stuff as I could find, skimming a whole lot, I found this, and the whole
submission went through, I can feel my brain, and I've learned a tonn of new stuff I dont know if I'll ever use in the pursuit of this, I
commentedo out the echoes now, but left them in as a footprint through what I think is probably some very messy code, I apologize in advance Prof! */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = new FormSubmission();
    $form->submit();
}
?>