<h2>New Contact Form Submission</h2>

<p><strong>First Name:</strong> {{ $details['f_name'] }}</p>
<p><strong>Last Name:</strong> {{ $details['l_name'] }}</p>
<p><strong>Company:</strong> {{ $details['company_name'] }}</p>
<p><strong>Email:</strong> {{ $details['email'] }}</p>
<p><strong>Mobile:</strong> {{ $details['mobile'] }}</p>
<p><strong>Country:</strong> {{ $details['country'] }}</p>
<p><strong>Website:</strong> {{ $details['weburl'] ?? 'N/A' }}</p>
<p><strong>Project Details:</strong><br>{{ $details['project_detail'] }}</p>
