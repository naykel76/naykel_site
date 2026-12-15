# Sending Mail with Laravel

<p class="lead">Quick reference for creating, configuring and previewing Laravel
mailables.</p>

## Create a Mailable

```bash +code
php artisan make:mail OrderShipped
```

To generate a Markdown template with the mailable, pass the view name.

```bash +code
php artisan make:mail OrderShipped --markdown=mail.orders.shipped
```

## Configure the Mailable

### Sender and Subject

Set the sender, reply-to address and subject in `envelope()`.

```php +code
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Envelope;

public function envelope(): Envelope
{
    return new Envelope(
        from: new Address('hello@example.com', 'Example'),
        replyTo: [
            new Address('sales@example.com', 'Example Sales'),
        ],
        subject: 'Order Shipped',
    );
}
```

<div class="bx info-light">Without a <code>from</code> address, the mailable
uses the global sender in <code>config/mail.php</code>.</div>

```php +code
'from' => [
    'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
    'name' => env('MAIL_FROM_NAME', 'Example'),
],
```

## Previewing Emails

### In the Browser

Return the mailable from a route, passing in any data the email needs.

```php +code
use App\Mail\OrderShipped;
use App\Models\Order;
use App\Models\User;

Route::get('/preview-email', function () {
    return new OrderShipped(User::factory()->make(), Order::factory()->make());
});
```

To preview the email, go to `/preview-email` in the browser.

### Sending Mail Manually

Send the mailable to your own address, passing in any data the email needs.

```php +code
use App\Mail\OrderShipped;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

Route::get('/send-email', function () {
    Mail::to('you@example.com')->send(
        new OrderShipped(User::factory()->make(), Order::factory()->make())
    );

    return 'Sent';
});
```

To send the email, go to `/send-email` in the browser, then check your inbox.

### Preview in the Log

Set the mailer to `log` in `.env`. Sent mail is then written to
`storage/logs/laravel.log` instead of being delivered.

```bash +code
MAIL_MAILER=log
```
