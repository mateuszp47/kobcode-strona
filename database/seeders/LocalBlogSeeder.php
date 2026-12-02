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
            FirstBlogPostSeeder::TITLE => FirstBlogPostSeeder::ATTRIBUTES,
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
