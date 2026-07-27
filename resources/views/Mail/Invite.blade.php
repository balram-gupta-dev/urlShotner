<!DOCTYPE html>
<html>
<body>

<h2>Invite to Join Our Application</h2>

<p>Hello,</p>

<p>You have been invited to join our application.</p>
<p>Company Name: {{ $data['company'] }}</p>
<p>Please click the link below to accept the invitation and register:</p>
<p><a href="{{ $data['url'] }}">Accept Invitation</a></p>

</body>
</html>