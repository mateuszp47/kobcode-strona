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
                'summary' => 'Oferta, realizacje i prosty kontakt pomagają klientowi zdecydować, czy warto się odezwać. Zobacz, co umieścić na stronie i jak sprawdzić ją przed publikacją.',
                'body' => <<<'HTML'
                    <h2>Od razu powiedz, czym się zajmujesz</h2>
                    <p>Klient powinien szybko zrozumieć, co oferujesz, dla kogo i na jakim obszarze działasz. Zamiast nagłówka „Kompleksowe rozwiązania dla każdego” napisz na przykład „Projektujemy i montujemy sauny ogrodowe z dostawą w całej Polsce”. Pod nagłówkiem umieść odnośnik do oferty lub wyceny.</p>

                    <h2>Pokaż, jak wygląda efekt współpracy</h2>
                    <p>Wybierz dwie lub trzy realizacje i przy każdej opisz, czego potrzebował klient i co zostało wykonane. Firma budowlana może pokazać zdjęcia przed i po, a producent dołączyć wymiary, materiały i wariant wyposażenia. Taki opis pomaga odbiorcy ocenić, czy wykonujesz projekty podobne do jego.</p>

                    <h2>Ułatw wysłanie pierwszego zapytania</h2>
                    <p>Poproś o dane potrzebne do pierwszej odpowiedzi. W wielu przypadkach wystarczy adres e-mail lub numer telefonu i krótki opis zlecenia. Jeśli do wyceny potrzebujesz wymiarów albo lokalizacji, podpowiedz w formularzu, jakie informacje warto podać. Po wysłaniu pokaż potwierdzenie i podaj realny czas odpowiedzi.</p>

                    <h2>Sprawdź stronę z telefonu</h2>
                    <ol>
                        <li>Wejdź na stronę główną i spróbuj szybko znaleźć interesującą Cię usługę.</li>
                        <li>Otwórz przykładową realizację i sprawdź, czy łatwo przejść z niej do kontaktu.</li>
                        <li>Wyślij próbne zapytanie i sprawdź, czy rzeczywiście dociera do skrzynki lub panelu.</li>
                    </ol>
                    <p>Jeśli któryś krok sprawia trudność, zacznij poprawki właśnie od niego. To konkretne miejsce, w którym klient może zrezygnować z kontaktu.</p>
                    HTML,
                'seo_title' => 'Co powinna zawierać strona firmowa? | KOBCODE',
            ],
            'Kiedy firmie przydaje się własny panel do obsługi zamówień?' => [
                'summary' => 'Jeśli zamówienia krążą między mailem, arkuszem i telefonem, sprawdź, które czynności warto przenieść do jednego panelu.',
                'body' => <<<'HTML'
                    <h2>Zacznij od jednego zamówienia</h2>
                    <p>Prześledź, co dzieje się od otrzymania zamówienia do jego wysyłki. Zapisz, kto przyjmuje zlecenie, gdzie sprawdza adres i kto potwierdza realizację. Jeśli te same dane ktoś przepisuje kilka razy, masz konkretny punkt do usprawnienia.</p>

                    <h2>Ustal, kto ma wykonać kolejny krok</h2>
                    <p>Na początek wystarczą lista zamówień, osoba odpowiedzialna i kilka statusów, np. „Nowe”, „W realizacji” i „Wysłane”. Na karcie zamówienia umieść adres dostawy oraz historię zmian. Pracownik może wtedy sprawdzić, kiedy skorygowano adres i kto wprowadził poprawkę.</p>

                    <h2>Sprawdź efekt na małej grupie zamówień</h2>
                    <p>Przez tydzień porównaj czas potrzebny na ustalenie statusu i liczbę ręcznych poprawek. Wynik pomoże zdecydować, czy kolejnym krokiem ma być integracja ze sklepem, automatyczny e-mail do klienta czy eksport dla magazynu.</p>
                    HTML,
                'seo_title' => 'Kiedy wdrożyć panel obsługi zamówień? | KOBCODE',
            ],
            'Jak przygotować materiały do nowej strony internetowej?' => [
                'summary' => 'Zbierz opisy usług, zdjęcia realizacji i dane kontaktowe. Zobacz, co warto przygotować przed rozpoczęciem projektu strony.',
                'body' => <<<'HTML'
                    <h2>Opisz usługi językiem klienta</h2>
                    <p>Przy każdej usłudze odpowiedz na trzy pytania. Dla kogo jest przeznaczona? Co klient otrzyma? Jak może poprosić o wycenę? Jeśli oferujesz montaż albo dostawę, dopisz obszar działania i warunki, które mają znaczenie dla klienta.</p>

                    <h2>Wybierz zdjęcia i dodaj kontekst</h2>
                    <p>Przygotuj oryginalne fotografie i podpisz foldery nazwami realizacji. Do każdego projektu dopisz krótki zakres prac oraz informacje, które można opublikować. Zdjęcie z opisem pomaga klientowi ocenić, czy pokazana realizacja odpowiada temu, czego szuka.</p>

                    <h2>Zbierz dane do kontaktu i ustal cel strony</h2>
                    <p>Zapisz aktualny numer telefonu, adres e-mail i godziny kontaktu. Wskaż główną czynność, którą klient ma wykonać na stronie, np. wysłać zapytanie o realizację. Od tego zależy, jakie pola znajdą się w formularzu i gdzie pojawią się przyciski kontaktowe.</p>
                    HTML,
                'seo_title' => 'Materiały do nowej strony internetowej | KOBCODE',
            ],
        ];

        foreach ($posts as $title => $post) {
            BlogPost::firstOrCreate(['title' => $title], $post + ['published_at' => now()]);
        }
    }
}
