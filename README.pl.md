# OpenMU Classic

*[English](README.md)*

Motyw WordPressa dla serwerów gry [OpenMU](https://github.com/MUnique/OpenMU): klasyczny portal
serwera MU Online w prawdziwym interfejsie gry Season 6.

![Strona główna](docs/screenshots/home.webp)

## Co to jest

- **Interfejs z gry.** Każdy panel to okno postaci z Season 6 (ramka, pasek tytułu, kamień),
  przyciski to kamienne przyciski z gry, pola mają cienką srebrną ramkę tabel z gry, kursor to miecz
  z gry. Wszystko to tekstury klienta w rozmiarze pikseli klienta, z obrazków dwa razy większych,
  więc są ostre także na ekranach o dużej gęstości.
- **Nagłówek z ekranu logowania** z logo MU, nazwą i opisem strony oraz przyciskami do stron Pobierz
  i Konto; podstrony mają jego niską wersję.
- **[Notice]**: tytuły najnowszych aktualności przewijają się pod nagłówkiem jak żółty komunikat
  systemowy z gry, po jednym (bez JavaScriptu wszystkie naraz).
- **Kule serwera**: gracze w grze wypełniają czerwoną kulę życia, niebieska kula many pokazuje, że
  serwer działa, jak w HUD.
- **Okno konta** w panelu: gość widzi Zaloguj i Rejestrację; zalogowany gracz widzi swój login
  i postacie (każda otwiera swój widok na stronie Konto) i może się tam wylogować.
- **Strona Komendy** z komendami czatu, których może użyć każdy gracz serwera OpenMU, w grupach jak
  okna gry, oraz skrótami klawiszowymi klienta.
- **Trzy kolumny** na stronie głównej: konto i serwer | aktualności | najlepsi gracze i najbliższe
  eventy, pod nimi siedem klas z renderami z klienta. Podstrony mają lewy panel; Ranking,
  Zbrojownia, Eventy i Mini gry mają szerokie okno.
- **Zbrojownia jak ekwipunek.** Motyw zawiera pliki klienta, których używa wtyczka OpenMU WP Connect:
  tekstury ekwipunku, render każdej klasy i dane przedmiotów z klienta, więc postacie pokazują się
  w oknach z gry z pełnymi opisami przedmiotów.
- **Kompletny dla edytora bloków.** Każdy blok edytora ma styl (sprawdzane automatycznym katalogiem
  wszystkich bloków), edytor wygląda jak strona, a wygląd z gry jest dostępny jako style bloków
  i wzorce.

| Zbrojownia | Podstrona |
|---|---|
| ![Zbrojownia z opisem przedmiotu](docs/screenshots/armory.webp) | ![Strona Eventy](docs/screenshots/page.webp) |
| **Telefon** | **Menu na telefonie** |
| ![Telefon](docs/screenshots/phone.webp) | ![Menu na telefonie](docs/screenshots/phone-menu.webp) |

## Wymagania

- WordPress 6.6 lub nowszy (motyw blokowy), PHP 8.1 lub nowszy.
- Wtyczka [OpenMU WP Connect](https://github.com/nolt/openmu-wp-connect) dla danych na żywo (status
  serwera, ranking, zbrojownia, eventy, mini gry, konto). Bez niej motyw działa; w miejscu kul osoby,
  które mogą edytować stronę, widzą podpowiedź, a odwiedzający nic.

## Instalacja

1. Pobierz `openmu-classic-<wersja>.zip` z [Releases](../../releases) i wgraj go w *Wygląd > Motywy >
   Dodaj nowy motyw > Wyślij motyw na serwer* albo skopiuj to repozytorium do
   `wp-content/themes/openmu-classic`.
2. Włącz go. Przy pierwszym włączeniu motyw zakłada strony portalu (Strona główna, Aktualności,
   Pobierz, Ranking, Eventy, Zbrojownia, Mini gry, Komendy, Konto) w języku strony i ustawia stronę
   główną oraz stronę wpisów, chyba że masz już własną stronę główną.
3. Wpisz prawdziwe linki do pobrania na stronie Pobierz, a stawki serwera w oknie *Serwer* lewego
   panelu (*Wygląd > Edytor > Wzorce > Lewy panel*).
4. Opcjonalnie: czerwona kula liczy graczy względem pojemności 500; zmień `capacity` bloku
   *Classic: kule serwera* w panelu na limit swojego serwera.

Menu w nagłówku pokazuje opublikowane strony w ich kolejności, dopóki nie zbudujesz menu w Edytorze
witryny. Przycisk *Rejestracja* w panelu pojawia się tylko wtedy, gdy blok konta na stronie Konto
pozwala na rejestrację. *Ikona witryny* ustawiona w WordPressie zastępuje domyślną ikonę motywu.

## Pliki klienta gry

`assets/ui/`, `assets/img/` i `openmu-client/` to pliki klienta MU Online (tekstury Season 6
z `Data/Interface`, grafika ekranu logowania, rendery klas i dane przedmiotów) - te same, które
rozprowadza otwarty klient MuMain. Należą do Webzen i nie są objęte GPL.

Motyw przekazuje `openmu-client/` wtyczce OpenMU WP Connect przez jej filtr
`openmu_wp_connect_client_assets`. Jeśli masz własne pliki w folderze wtyczki
(`wp-content/uploads/openmu-wp-connect-client/`), wygrywają one.

## Bloki, style i wzorce

| Co | Gdzie |
|---|---|
| Okno gry, Wgłębienie, Opis przedmiotu, Kroki numerowane | blok Grupa > Style |
| Złoty | blok Przycisk > Style |
| Ornament | blok Separator > Style |
| Komunikat [Notice] | blok Akapit > Style |
| Klejnoty | blok Lista > Style |
| W ramce | blok Obrazek > Style |
| Tabela z gry | blok Tabela > Style |
| Okno gry, Opis przedmiotu, Komunikat, Okno klas, Opcje pobierania | Wzorce > MU Online |
| Nagłówek z ekranu logowania, linia komunikatów, kule serwera, klasy postaci, okno konta | bloki w kategorii *Motyw* |

Paleta ma kolory tekstu z gry (zieleń Excellent, błękit opcji, żółć komunikatów, czerwień
wymagań...) do opisów przedmiotów.

## Tłumaczenia

Angielski i polski (`languages/pl_PL.po`). Nazwy klas, przedmiotów, map i eventów zostają po
angielsku w każdym języku, jak w kliencie gry.

## Licencja

Kod motywu: GPL-2.0-or-later, zobacz [LICENSE](LICENSE). Fonty: Cinzel i Noto Sans, SIL Open Font
License 1.1. Grafiki gry: Webzen (patrz wyżej). MU Online jest znakiem towarowym Webzen; projekt nie
jest powiązany z Webzen.
