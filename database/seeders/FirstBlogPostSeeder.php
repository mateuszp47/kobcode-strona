<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use Illuminate\Database\Seeder;

class FirstBlogPostSeeder extends Seeder
{
    public const TITLE = 'Co powinna zawierać strona firmowa, żeby klienci wysyłali zapytania?';

    public const ATTRIBUTES = [
        'summary' => 'Dobra strona firmowa pokazuje ofertę, przykłady realizacji i prostą drogę do wyceny. Zobacz, jak ułożyć te elementy na stronie usługowej lub w katalogu produktów.',
        'seo_title' => 'Co powinna zawierać strona firmowa? | KOBCODE',
        'seo_description' => 'Sprawdź, co umieścić na stronie firmowej. Przykłady sekcji oferty, kart produktów, realizacji i formularzy, które ułatwiają wysłanie zapytania.',
        'body' => <<<'HTML'
            <h2>Jakie podstrony powinna mieć strona firmowa?</h2>
            <p>Na początek zaplanuj stronę główną, ofertę, realizacje i kontakt. Na stronie głównej odpowiedz w pierwszym ekranie na trzy pytania: co robisz, dla kogo i na jakim obszarze działasz. Użyj nazwy usługi w nagłówku i dodaj przycisk prowadzący do konkretnej czynności, np. „Zobacz modele” albo „Poproś o wycenę”.</p>
            <p>Wydziel podstronę dla usługi, która ma własny zakres i osobny zestaw pytań klientów. Firma montująca rolety i bramy garażowe może opisać te usługi oddzielnie. Na każdej podstronie umieść przykłady wykonania, informacje potrzebne do wyceny i link do kontaktu. Jeśli działasz lokalnie, podaj rzeczywisty obszar dojazdu na stronie oferty.</p>

            <h2>Co umieścić w katalogu produktów producenta?</h2>
            <p>Karta produktu powinna pomóc klientowi ocenić, czy dany model pasuje do jego potrzeb. Zacznij od zastosowania, podstawowych parametrów, wariantów i zdjęć. W katalogu piwniczek betonowych klient może sprawdzać wymiary, rodzaj wejścia i warunki dostawy. W katalogu saun będzie szukać liczby miejsc, rodzaju pieca i konfiguracji wyposażenia. Gdy klient otwiera formularz z karty produktu, przekaż jego nazwę razem z zapytaniem.</p>
            <p>KOBCODE wykonało dla Walbud24 serwis z kategoriami, kartami produktów i panelem edycji katalogu. Zobacz ten projekt oraz inne <a href="/realizacje">realizacje stron i katalogów KOBCODE</a>, jeśli planujesz podobną strukturę oferty.</p>

            <h2>Jak pokazać realizacje i ułatwić zapytanie o wycenę?</h2>
            <p>Do zdjęć realizacji dodaj zadanie klienta, zakres prac i informację o wykonanym rozwiązaniu. Przy remoncie obiektu może to być powierzchnia i czas prac, a przy projekcie strony zakres katalogu albo sposób rezerwacji. Odnośnik z realizacji do właściwej usługi pomoże odbiorcy przejść od przykładu do oferty.</p>
            <p>W formularzu zapytaj o dane potrzebne do pierwszej odpowiedzi. Jeśli firma wykonuje pomiary na miejscu, może poprosić o miejscowość i przybliżone wymiary. Gdy zakres wymaga rozmowy, wystarczy pole na opis sprawy i jeden kanał kontaktu. Po wysłaniu potwierdź przyjęcie zgłoszenia i podaj termin odpowiedzi, którego możesz dotrzymać.</p>

            <h2>Jak sprawdzić stronę przed publikacją?</h2>
            <ol>
                <li>Na telefonie znajdź usługę z poziomu strony głównej i sprawdź, czy jej zakres jest jasny.</li>
                <li>Otwórz produkt lub realizację i znajdź przycisk prowadzący do zapytania.</li>
                <li>Wyślij próbne zgłoszenie i sprawdź, czy dotarło z informacją o wybranym produkcie lub usłudze.</li>
                <li>Poproś osobę spoza firmy, żeby znalazła odpowiedź na jedno typowe pytanie klienta.</li>
            </ol>
            <p>Jeśli przygotowujesz nową witrynę, zobacz zakres <a href="/uslugi/strony-internetowe">projektowania stron firmowych i katalogów produktów</a> w KOBCODE.</p>
            HTML,
    ];

    public function run(): void
    {
        BlogPost::firstOrCreate(
            ['title' => self::TITLE],
            self::ATTRIBUTES + ['published_at' => now()],
        );
    }
}
