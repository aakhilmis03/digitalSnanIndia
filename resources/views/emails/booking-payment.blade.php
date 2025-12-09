<h2>Dear {{ $data['name'] }},</h2>

<p>Your booking is successfully completed!</p>

<!--<p><strong>Payment Amount:</strong> ₹{{ $data['amount'] }}</p>-->
<p><strong>Payment Amount:</strong> ₹{{ $data['amount'] / 100 }}</p>

<p><strong>Booking Details:</strong></p>
<ul>
    <li><strong>Name:</strong> {{ $data['name'] }}</li>
    <li><strong>Email:</strong> {{ $data['email'] }}</li>
    <li><strong>Phone:</strong> {{ $data['phone'] }}</li>
    <li><strong>Date:</strong> {{ $data['date'] }}</li>
    <li><strong>Time:</strong> {{ $data['time'] }}</li>
    <li><strong>Instagram Post:</strong> 
        {{ $data['instagram_post'] == 1 ? 'Enabled' : 'Disabled' }}
    </li>
</ul>

<p>Thank you for booking with <strong>Digital Snan India</strong>.</p>
<p>We will contact you soon!</p>
