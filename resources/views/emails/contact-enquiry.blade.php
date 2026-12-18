<h1>New project enquiry</h1>

<p><strong>Name:</strong> {{ $enquiry['name'] }}</p>
<p><strong>Email:</strong> {{ $enquiry['email'] }}</p>
<p><strong>Phone:</strong> {{ $enquiry['phone'] ?: 'Not provided' }}</p>
<p><strong>Service:</strong> {{ $enquiry['service'] }}</p>

<h2>Project details</h2>
<p>{!! nl2br(e($enquiry['message'])) !!}</p>
