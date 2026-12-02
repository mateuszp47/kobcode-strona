<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use Illuminate\Database\Seeder;

class LocalBlogSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            return;
        }

        $posts = [
            'Co powinna zawierać strona firmowa, żeby klienci wysyłali zapytania?' => [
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
            ],
            'Kiedy firmie przydaje się własny panel do obsługi zamówień?' => [
                'summary' => 'Sprawdź, kiedy panel do obsługi zamówień uporządkuje pracę handlowców, magazynu i obsługi klienta. Zobacz przykładowy proces, role użytkowników i zakres pierwszej wersji.',
                'seo_title' => 'Panel do obsługi zamówień dla firmy – kiedy wdrożyć? | KOBCODE',
                'seo_description' => 'Kiedy warto wdrożyć panel do obsługi zamówień? Zobacz przykładowe statusy, role, integracje i kryteria wyboru systemu dla producenta lub hurtowni.',
                'body' => <<<'HTML'
                    <h2>Kiedy firma potrzebuje panelu do obsługi zamówień?</h2>
                    <p>Panel przydaje się, gdy jedno zamówienie przechodzi przez kilka osób lub systemów. Handlowiec zapisuje warunki w mailu, magazyn dostaje listę w arkuszu, a obsługa klienta pyta telefonicznie, czy przesyłka już wyszła. Jeżeli pracownicy regularnie szukają aktualnego statusu, przepisują adresy lub używają różnych wersji tego samego pliku, zacznij od opisania tych przypadków.</p>
                    <p>Weź kilka faktycznych zamówień z różnych kanałów i prześledź ich drogę od zgłoszenia do wysyłki. Wypisz osoby odpowiedzialne, potrzebne dane oraz wyjątki, np. zmianę adresu po akceptacji. Przy wyborze gotowego narzędzia albo aplikacji na zamówienie sprawdź, jak każde rozwiązanie obsłuży właśnie te wyjątki.</p>

                    <h2>Co powinien zawierać system obsługi zamówień?</h2>
                    <ul>
                        <li><strong>Lista zamówień:</strong> numer, kanał wpływu, opiekun, status i termin realizacji.</li>
                        <li><strong>Karta zamówienia:</strong> pozycje, ilości, adres dostawy, notatki oraz historia zmian.</li>
                        <li><strong>Uprawnienia:</strong> handlowiec dodaje zlecenie, obsługa przydziela je do realizacji, a magazyn aktualizuje etap kompletacji.</li>
                        <li><strong>Obsługa wyjątków:</strong> widoczne oznaczenia braków towaru, zmian adresu i zamówień wymagających kontaktu z klientem.</li>
                    </ul>
                    <p>Ustal dla każdego statusu, kto go nadaje i kiedy. „Gotowe do wysyłki” może oznaczać, że wszystkie pozycje są skompletowane i magazyn ma poprawny adres. Wtedy pracownik obsługi łatwo sprawdzi, czy może podać klientowi termin odbioru.</p>

                    <h2>Kiedy dołączyć ERP, sklep lub platformę B2B?</h2>
                    <p>Ustal, który system przechowuje aktualne dane dla cen, dostępności towaru i statusu wysyłki. Jeśli ceny pochodzą z systemu zewnętrznego, opisz, kiedy panel ma je pobrać i jak pracownik zobaczy błąd importu. Jeśli hurtownia chce, żeby kontrahenci samodzielnie składali zamówienia, rozważ także <a href="/uslugi/platformy-b2b">platformę zamówień B2B dla hurtowni</a>. Przykład pracy z zamówieniami i kontami kontrahentów znajdziesz w realizacji CERMAX w <a href="/realizacje">portfolio KOBCODE</a>.</p>

                    <h2>Jak zaplanować pierwszą wersję i ocenić efekt?</h2>
                    <p>Wybierz jeden kanał, np. zamówienia od przedstawicieli, i przetestuj ścieżkę od zgłoszenia do wysyłki. Przed wdrożeniem sprawdź, ile czasu zajmuje ręczne wpisanie zamówienia, jak często trzeba poprawiać adres i ile zgłoszeń wymaga dopytania o status. Po pilotażu porównaj te same pomiary dla podobnej grupy zamówień.</p>
                    <p>Do rozmowy o projekcie przygotuj zanonimizowany przykład zamówienia, listę ról i nazwy używanych systemów. Zobacz, jak KOBCODE projektuje <a href="/uslugi/aplikacje-internetowe">aplikacje webowe i panele administracyjne dla firm</a>.</p>
                    HTML,
            ],
            'Jak przygotować materiały do nowej strony internetowej?' => [
                'summary' => 'Lista materiałów do nowej strony firmowej. Przygotuj opisy usług, zdjęcia, dane kontaktowe i listę potrzebnych funkcji. Przy przebudowie spisz również dotychczasowe adresy.',
                'seo_title' => 'Materiały do strony internetowej – lista dla firmy | KOBCODE',
                'seo_description' => 'Co przygotować do stworzenia strony firmowej? Lista treści, zdjęć, danych, funkcji i obecnych adresów URL potrzebnych do projektu oraz wyceny.',
                'body' => <<<'HTML'
                    <h2>Co przygotować przed wyceną strony internetowej?</h2>
                    <p>Przygotuj krótki opis firmy i cel strony. Zapisz, czy klient powinien wysłać zapytanie, umówić termin, przejrzeć katalog czy zadzwonić. Dodaj listę najważniejszych usług, przewidywaną liczbę produktów, potrzebne języki oraz funkcje, np. formularz wyceny, rezerwacje lub samodzielną edycję oferty. Te informacje pozwalają zorientować się, ile typów podstron i funkcji wymaga projekt.</p>
                    <p>Do opisu możesz dołączyć przykładową kartę produktu, aktualny plik z ofertą i jedną lub dwie strony referencyjne. Wskaż konkretny element, który Ci odpowiada, np. sposób porównania wariantów albo prostą rezerwację na telefonie.</p>

                    <h2>Jak przygotować opisy usług i produktów?</h2>
                    <p>Przy każdej usłudze podaj nazwę, odbiorcę, zakres, obszar działania i dane potrzebne do wyceny. Pomocne są pytania, które klienci często zadają przed zamówieniem. Jeśli kilka usług ma wspólny proces, opisz go raz i dodaj charakterystyczne szczegóły przy każdej z nich.</p>
                    <p>Jeśli witryna ma mieć katalog, przygotuj arkusz z jednym produktem w każdym wierszu. Ustal kolumny z nazwą, kategorią, wymiarami, wariantami i nazwami plików zdjęć. Dodaj informacje o dostępności lub dostawie, jeśli klient potrzebuje ich przy wyborze. Taki arkusz przyda się również przy aktualizacji katalogu po uruchomieniu strony.</p>

                    <h2>Jakie zdjęcia i dane firmowe zebrać?</h2>
                    <ul>
                        <li>Logo w pliku wektorowym, np. SVG lub PDF, oraz kolory marki, jeśli są ustalone.</li>
                        <li>Oryginalne zdjęcia produktów, zespołu i realizacji, które firma może opublikować.</li>
                        <li>Krótki opis każdej realizacji z zakresem prac i podpisami do zdjęć.</li>
                        <li>Numer telefonu, e-mail, adres firmy, godziny kontaktu oraz osobę odbierającą zapytania.</li>
                    </ul>

                    <h2>Co zachować przy przebudowie istniejącej strony?</h2>
                    <p>Spisz adresy obecnych usług, produktów i artykułów. W Google Search Console sprawdź, które podstrony mają kliknięcia i wyświetlenia. Przy każdej zapisz, czy treść zostaje, wymaga aktualizacji albo ma zostać przeniesiona. Jeśli adres się zmienia, wskaż jego odpowiednik, żeby wykonawca mógł zaplanować przekierowanie.</p>
                    <p>Ustal też, kto zarządza domeną, hostingiem i pocztą. W przypadku przebudowy działającego serwisu zobacz, co KOBCODE uwzględnia w <a href="/uslugi/modernizacja-stron-internetowych">modernizacji strony firmowej</a>.</p>

                    <h2>Co wysłać wykonawcy na początek?</h2>
                    <p>Do pierwszego kontaktu wystarczy opis celu, lista podstron lub produktów i przykładowe materiały. Oznacz, które treści są gotowe, a które jeszcze trzeba opracować. Jeśli zakres jest już wstępnie ustalony, <a href="/kontakt">prześlij KOBCODE opis strony do wyceny</a>.</p>
                    HTML,
            ],
        ];

        foreach ($posts as $title => $attributes) {
            $post = BlogPost::firstOrNew(['title' => $title]);

            if (! $post->exists) {
                $post->published_at = now();
            }

            $post->fill($attributes)->save();
        }
    }
}
