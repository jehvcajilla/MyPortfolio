<?php
include 'database/connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $arrival_date = $_POST['arrival_date'];
    $departure_date = $_POST['departure_date'];
    $total_guests = $_POST['total_guests'];
    $total_rooms = $_POST['total_rooms'];

    $accommodation_type = $_POST['accommodation_type'];
    $additional_requirements = $_POST['additional_requirements'];

    $primary_guest_name = $_POST['primary_guest_name'];
    $email_address = $_POST['email_address'];
    $contact_number = $_POST['contact_number'];

    $created_at = date('Y-m-d H:i:s');

    $stmt = $con->prepare("INSERT INTO reservations (
        arrival_date, 
        departure_date, 
        total_guests, 
        total_rooms, 
        accommodation_type, 
        additional_requirements, 
        primary_guest_name, 
        email_address, 
        contact_number,
        created_at
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param(
        "ssiiisssss",
        $arrival_date,
        $departure_date,
        $total_guests,
        $total_rooms,
        $accommodation_type,
        $additional_requirements,
        $primary_guest_name,
        $email_address,
        $contact_number,
        $created_at
    );

    if ($stmt->execute()) {
        echo "Reservation submitted successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $con->close();
}
?>



<section id="booking" class="booking section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="reservation-wrapper">

          <div class="reservation-header text-center" data-aos="fade-up" data-aos-delay="200">
            <h2>Reserve Your Stay</h2>
            <p class="lead">Experience unmatched hospitality with our streamlined booking process</p>
          </div>

          <div class="booking-grid">

            <div class="booking-form-section" data-aos="fade-right" data-aos-delay="300">
              <div class="form-container">
                <form class="reservation-form" action="" method="POST">

                  <div class="form-section">
                    <h4>Booking Details</h4>
                    <div class="form-grid">
                      <div class="form-group">
                        <label for="arrival-date" class="form-label">Arrival Date</label>
                        <input type="date" class="form-control" id="arrival-date" name="arrival_date" required>
                      </div>
                      <div class="form-group">
                        <label for="departure-date" class="form-label">Departure Date</label>
                        <input type="date" class="form-control" id="departure-date" name="departure_date" required>
                      </div>
                      <div class="form-group">
                        <label for="guest-count" class="form-label">Total Guests</label>
                        <select class="form-select" id="guest-count" name="total_guests" required>
                          <option value="">Choose guests</option>
                          <option value="1">1 Guest</option>
                          <option value="2">2 Guests</option>
                          <option value="3">3 Guests</option>
                          <option value="4">4 Guests</option>
                          <option value="5">5+ Guests</option>
                        </select>
                      </div>
                      <div class="form-group">
                        <label for="room-count" class="form-label">Total Rooms</label>
                        <select class="form-select" id="room-count" name="total_rooms" required>
                          <option value="">Choose rooms</option>
                          <option value="1">1 Room</option>
                          <option value="2">2 Rooms</option>
                          <option value="3">3 Rooms</option>
                          <option value="4">4+ Rooms</option>
                        </select>
                      </div>
                    </div>
                  </div>

                  <div class="form-section">
                    <h4>Room Preferences</h4>
                    <div class="form-group">
                      <label for="accommodation-type" class="form-label">Accommodation Type</label>
                      <select class="form-select" id="accommodation-type" name="accommodation_type">
                        <option value="">No preference</option>
                        <option value="classic">Classic Room</option>
                        <option value="premium">Premium Room</option>
                        <option value="junior-suite">Junior Suite</option>      
                        <option value="luxury-suite">Luxury Suite</option>
                        <option value="penthouse">Penthouse Suite</option>
                      </select>
                    </div>
                    <div class="form-group">
                      <label for="additional-notes" class="form-label">Additional Requirements</label>
                      <textarea class="form-control" id="additional-notes" name="additional_requirements"></textarea>
                    </div>
                  </div>

                  <div class="form-section">
                    <h4>Guest Information</h4>
                    <div class="form-grid">
                      <div class="form-group full-width">
                        <label for="primary-guest" class="form-label">Primary Guest Name</label>
                        <input type="text" class="form-control" id="primary-guest" name="primary_guest_name" required>
                      </div>
                      <div class="form-group">
                        <label for="contact-email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="contact-email" name="email_address" required>
                      </div>
                      <div class="form-group">
                        <label for="contact-phone" class="form-label">Contact Number</label>
                        <input type="tel" class="form-control" id="contact-phone" name="contact_number" required>
                      </div>
                    </div>
                  </div>

                  <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                      <i class="bi bi-calendar-plus me-2"></i>
                      Submit Reservation Request
                    </button>
                  </div>

                </form>
              </div>
            </div>
    </section>