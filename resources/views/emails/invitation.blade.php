<!doctype html>
<html>
  <body>
    <p>Hello,</p>
    <p>You have been invited as {{ $inv->role }} to {{ $inv->company?->name ?? 'a new company' }}.</p>
    <p>Accept here: <a href="{{ $url }}">{{ $url }}</a></p>
  </body>
</html>
