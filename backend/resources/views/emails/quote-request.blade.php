<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>New Enquiry</title>
<style>
  body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; color: #333; }
  .wrapper { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 6px; overflow: hidden; }
  .header { background: #1a1a1a; padding: 24px 32px; }
  .header h1 { color: #c8a84b; margin: 0; font-size: 20px; letter-spacing: 1px; text-transform: uppercase; }
  .header p { color: #aaa; margin: 4px 0 0; font-size: 13px; }
  .body { padding: 32px; }
  .badge { display: inline-block; background: #c8a84b; color: #1a1a1a; font-size: 11px; font-weight: bold;
           text-transform: uppercase; letter-spacing: 1px; padding: 3px 10px; border-radius: 3px; margin-bottom: 20px; }
  table { width: 100%; border-collapse: collapse; }
  td { padding: 10px 0; border-bottom: 1px solid #f0f0f0; vertical-align: top; }
  td:first-child { font-weight: bold; color: #666; font-size: 13px; width: 140px; }
  td:last-child { color: #222; font-size: 14px; }
  .message-block { background: #f9f9f9; border-left: 3px solid #c8a84b; padding: 14px 16px;
                   margin-top: 24px; font-size: 14px; line-height: 1.6; white-space: pre-wrap; }
  .footer { padding: 16px 32px; background: #f9f9f9; font-size: 12px; color: #999; border-top: 1px solid #eee; }
</style>
</head>
<body>
<div class="wrapper">
  <div class="header">
    <h1>Mangroves Global</h1>
    <p>New enquiry received via website</p>
  </div>
  <div class="body">
    <span class="badge">{{ ucfirst($quoteRequest->division) }} Division</span>
    <table>
      <tr>
        <td>Name</td>
        <td>{{ $quoteRequest->name }}</td>
      </tr>
      <tr>
        <td>Email</td>
        <td><a href="mailto:{{ $quoteRequest->email }}" style="color:#c8a84b;">{{ $quoteRequest->email }}</a></td>
      </tr>
      @if($quoteRequest->phone)
      <tr>
        <td>Phone</td>
        <td>{{ $quoteRequest->phone }}</td>
      </tr>
      @endif
      @if($quoteRequest->company)
      <tr>
        <td>Company</td>
        <td>{{ $quoteRequest->company }}</td>
      </tr>
      @endif
      @if($quoteRequest->subject)
      <tr>
        <td>Subject</td>
        <td>{{ $quoteRequest->subject }}</td>
      </tr>
      @endif
      <tr>
        <td>Received</td>
        <td>{{ $quoteRequest->created_at->format('d M Y, g:i A') }}</td>
      </tr>
    </table>
    <div class="message-block">{{ $quoteRequest->message }}</div>
  </div>
  <div class="footer">
    This is an automated notification from mangrovesglobal.com &mdash; reply directly to the sender's email above.
  </div>
</div>
</body>
</html>
