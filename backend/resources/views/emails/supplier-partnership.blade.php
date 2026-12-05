<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Supplier Partnership Enquiry</title>
<style>
  body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; color: #333; }
  .wrapper { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 6px; overflow: hidden; }
  .header { background: #1a1a1a; padding: 24px 32px; }
  .header h1 { color: #c8a84b; margin: 0; font-size: 20px; letter-spacing: 1px; text-transform: uppercase; }
  .header p { color: #aaa; margin: 4px 0 0; font-size: 13px; }
  .body { padding: 32px; }
  .badge { display: inline-block; background: #c8a84b; color: #1a1a1a; font-size: 11px; font-weight: bold;
           text-transform: uppercase; letter-spacing: 1px; padding: 3px 10px; border-radius: 3px; margin-bottom: 20px; }
  .section-title { font-size: 12px; font-weight: bold; text-transform: uppercase; color: #999;
                   letter-spacing: 1px; margin: 24px 0 8px; border-top: 1px solid #eee; padding-top: 16px; }
  table { width: 100%; border-collapse: collapse; }
  td { padding: 9px 0; border-bottom: 1px solid #f0f0f0; vertical-align: top; }
  td:first-child { font-weight: bold; color: #666; font-size: 13px; width: 160px; }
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
    <p>New supplier partnership enquiry</p>
  </div>
  <div class="body">
    <span class="badge">Supplier Partnership</span>

    <p class="section-title">Company Details</p>
    <table>
      <tr><td>Company</td><td>{{ $enquiry->company_name }}</td></tr>
      <tr><td>Contact Person</td><td>{{ $enquiry->contact_person }}</td></tr>
      <tr><td>Email</td><td><a href="mailto:{{ $enquiry->email }}" style="color:#c8a84b;">{{ $enquiry->email }}</a></td></tr>
      <tr><td>Phone</td><td>{{ $enquiry->phone }}</td></tr>
      <tr><td>Country</td><td>{{ $enquiry->country }}</td></tr>
      @if($enquiry->city_state)
      <tr><td>City / State</td><td>{{ $enquiry->city_state }}</td></tr>
      @endif
      @if($enquiry->website)
      <tr><td>Website</td><td>{{ $enquiry->website }}</td></tr>
      @endif
    </table>

    <p class="section-title">Products</p>
    <table>
      <tr><td>Primary Products</td><td>{{ $enquiry->primary_products }}</td></tr>
      @if($enquiry->product_categories)
      <tr><td>Categories</td><td>{{ $enquiry->product_categories }}</td></tr>
      @endif
      @if($enquiry->grades_specifications)
      <tr><td>Grades / Specs</td><td>{{ $enquiry->grades_specifications }}</td></tr>
      @endif
      @if($enquiry->packaging)
      <tr><td>Packaging</td><td>{{ $enquiry->packaging }}</td></tr>
      @endif
      @if($enquiry->certifications)
      <tr><td>Certifications</td><td>{{ $enquiry->certifications }}</td></tr>
      @endif
    </table>

    <p class="section-title">Capacity &amp; Partnership</p>
    <table>
      @if($enquiry->export_markets)
      <tr><td>Export Markets</td><td>{{ $enquiry->export_markets }}</td></tr>
      @endif
      @if($enquiry->monthly_capacity)
      <tr><td>Monthly Capacity</td><td>{{ $enquiry->monthly_capacity }}</td></tr>
      @endif
      @if($enquiry->moq)
      <tr><td>MOQ</td><td>{{ $enquiry->moq }}</td></tr>
      @endif
      @if($enquiry->existing_uae_customers)
      <tr><td>UAE Customers</td><td>{{ $enquiry->existing_uae_customers }}</td></tr>
      @endif
      <tr><td>Objective</td><td>{{ $enquiry->partnership_objective }}</td></tr>
      <tr><td>Received</td><td>{{ $enquiry->created_at->format('d M Y, g:i A') }}</td></tr>
    </table>

    @if($enquiry->message)
    <div class="message-block">{{ $enquiry->message }}</div>
    @endif
  </div>
  <div class="footer">
    This is an automated notification from mangrovesglobal.com &mdash; reply directly to the sender's email above.
  </div>
</div>
</body>
</html>
