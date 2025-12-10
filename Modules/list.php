<table class="data table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Guest Name</th>
            <th>Email</th>
            <th>Contact No</th>
    </thead>
   <tbody>
    <?php
    $con = new mysqli('localhost', 'root', '', 'booking');
        if ($con->connect_error) {
            die("Connection failed: " . $con->connect_error);
        }
        $sql = "SELECT id, primary_guest_name, email_address, contact_number FROM reservations";
        $result = $con->query($sql);    
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . $row["id"] . "</td>
                        <td>" . $row["primary_guest_name"] . "</td>
                        <td>" . $row["email_address"] . "</td>
                        <td>" . $row["contact_number"] . "</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No reservations found</td></tr>";
        }
        ?>
   </tbody>
</table>