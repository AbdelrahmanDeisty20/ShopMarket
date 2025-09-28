<?php
namespace App\Services;

use Twilio\Rest\Client;
use App\Models\User;
use App\Settings\GeneralSettings;
use Filament\Notifications\Events\DatabaseNotificationsSent;
use Filament\Notifications\Notification as FilamentNotification;
use Filament\Notifications\Actions\Action;
use Illuminate\Support\Facades\Http;

class TwilioService
{
    protected $client;

    public function __construct()
    {
        $this->client = new Client(
            config('services.twilio.sid'),
            config('services.twilio.token')
        );
    }

    public function sendSms($to, $message)
    {
        return $this->client->messages->create($to, [
            'from' => config('services.twilio.from'),
            'body' => $message,
        ]);
    }
}
function getSetting($key, $lang = null)
{
    $generalSettings = app(abstract: GeneralSettings::class);

    if ($lang == null) {
        $property = $key;
    } else {
        $property = $key . '__' . $lang;
    }

    return $generalSettings->$property ?? null;
}
function transWord($word, $lang = null)
{
    if (!$lang) {
        $lang = app()->getLocale();
    }

    $translationsFile = 'translations.json';

    // Check if the translations file exists, and create it if not
    if (!file_exists($translationsFile)) {
        file_put_contents($translationsFile, json_encode([], JSON_PRETTY_PRINT));
    }

    // Load existing translations from the JSON file
    $translations = json_decode(file_get_contents($translationsFile), true);

    // Check if the translation already exists for the given word and locale
    if (isset($translations[$lang][$word])) {
        $translatedWord = $translations[$lang][$word];
    } else {
        // If not found, translate the word
        $translateClient = new \Stichoza\GoogleTranslate\GoogleTranslate();

        // إضافة هذه السطور لحل مشكلة SSL
        $translateClient->setOptions([
            'verify' => false, // تعطيل التحقق من SSL
        ]);

        // أو بدلاً من ذلك يمكنك تحديد مسار الشهادات
        // $translateClient->setOptions([
        //     'verify' => 'C:\curl\cacert.pem', // استخدام مسار الشهادات
        // ]);

        $translatedWord = $translateClient->setSource(null)->setTarget($lang)->translate($word);

        // Save the translated word to the JSON file
        $translations[$lang][$word] = $translatedWord;
        file_put_contents($translationsFile, json_encode($translations, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    return $translatedWord;
}

function sendNotifyAdmin($title, $label, $route)
{
    $admin = User::where('id', 1)->first();
    FilamentNotification::make()
        ->title($title)
        ->actions([
            Action::make('view')
                ->label($label)
                ->button()

                ->url(function () use ($route) {
                    return $route;
                })
                ->markAsRead()

        ])
        // ->broadcast(User::role('admin')->first());
        ->sendToDatabase($admin);

    event(new DatabaseNotificationsSent($admin));
}
class PaymobService
{
    public static function authenticate()
    {
        $response = Http::post("https://accept.paymob.com/api/auth/tokens", [
            "api_key" => env("PAYMOB_API_KEY"),
        ]);
        return $response->json("token");
    }

    public static function createOrder($authToken, $amount)
    {
        $response = Http::post("https://accept.paymob.com/api/ecommerce/orders", [
            "auth_token" => $authToken,
            "delivery_needed" => false,
            "amount_cents" => intval($amount * 100),
            "currency" => "EGP",
            "items" => []
        ]);
        return $response->json("id");
    }

    public static function getPaymentToken($authToken, $orderId, $amount, $checkout)
    {
        $response = Http::post("https://accept.paymob.com/api/acceptance/payment_keys", [
            "auth_token" => $authToken,
            "amount_cents" => intval($amount * 100),
            "expiration" => 3600,
            "order_id" => $orderId,
            "billing_data" => [
                "first_name"    => $checkout->fullName ?? "Test",
                "last_name"     => $checkout->fullName ?? "User",
                "email"         => $checkout->email ?? "test@test.com",
                "phone_number"  => $checkout->phone ?? "01111111111",
                "street"        => $checkout->address ?? "NA",
                "building"      => "NA",
                "floor"         => "NA",
                "apartment"     => "NA",
                "city"          => $checkout->city ?? "Cairo",
                "state"         => "NA",
                "country"       => $checkout->country ?? "EG",
                "postal_code"   => "NA",
                "shipping_method" => "NA"
            ],

            "currency" => "EGP",
            "integration_id" => env("PAYMOB_INTEGRATION_ID"),
        ]);
        return $response->json("token");
    }

    public static function getIframeUrl($paymentToken)
    {
        return "https://accept.paymob.com/api/acceptance/iframes/" . env("PAYMOB_IFRAME_ID") . "?payment_token=" . $paymentToken;
    }
}
