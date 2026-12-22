<?php
// Maakt een biljet als jpg, zodat Slack het als afbeelding kan tonen.
// Gebruik: biljet.php?bedrag=6543&project=Plotfish&klant=Stig
// Nodig: PHP 7.4 of hoger met GD en FreeType.

// Het bedrag kiest het biljet, van laag naar hoog. Onder het eerste bedrag krijg je ook het eerste.
// Hou deze grenzen gelijk met biljet.svg. De kleur is die van de tekst.
const BILJETTEN = [
    ['vanaf' => 500,   'beeld' => 'uil',   'kleur' => [37, 64, 85]],
    ['vanaf' => 1000,  'beeld' => 'kat',   'kleur' => [107, 15, 31]],
    ['vanaf' => 1500,  'beeld' => 'hond',  'kleur' => [15, 77, 107]],
    ['vanaf' => 2500,  'beeld' => 'vos',   'kleur' => [107, 58, 15]],
    ['vanaf' => 5000,  'beeld' => 'eend',  'kleur' => [26, 96, 44]],
    ['vanaf' => 10000, 'beeld' => 'leeuw', 'kleur' => [107, 90, 15]],
];
const VET = __DIR__ . '/fonts/SourceSansPro-Bold.ttf';
const HALFVET = __DIR__ . '/fonts/SourceSansPro-SemiBold.ttf';
const CREME = [251, 246, 233];

function lees(string $naam, string $standaard): string
{
    $v = $_GET[$naam] ?? '';
    if (!is_string($v) || !preg_match('//u', $v)) {
        return $standaard;
    }
    $v = trim(preg_replace('/[\s\p{C}]+/u', ' ', $v));
    $v = preg_replace('/^(.{200}).*$/us', '$1', $v);
    return $v === '' ? $standaard : $v;
}

// Aanvaardt 6543, 6543.50, 6.543,50 en 1,000.00€. Een los scheidingsteken met
// drie cijfers erachter is een duizendtal.
function waarde(string $ruw): ?float
{
    $t = preg_replace('/€|EUR|\s/iu', '', $ruw);
    $i = max((int) strrpos($t, ','), (int) strrpos($t, '.'));
    $beide = strpos($t, ',') !== false && strpos($t, '.') !== false;
    if ($i > 0 && ($beide || !preg_match('/^\d{1,3}([.,]\d{3})+$/', $t))) {
        $t = str_replace([',', '.'], '', substr($t, 0, $i)) . '.' . substr($t, $i + 1);
    } else {
        $t = str_replace([',', '.'], '', $t);
    }
    return is_numeric($t) ? (float) $t : null;
}

function breedte(string $tekst, string $font, float $px): float
{
    $b = imagettfbbox($px * .75, 0, $font, $tekst);
    return $b[2] - $b[0];
}

function passend(string $tekst, string $font, float $px, float $max): float
{
    $b = breedte($tekst, $font, $px);
    return $b > $max ? $px * $max / $b : $px;
}

function schrijf($im, string $tekst, string $font, float $px, float $x, float $y, array $kleur, bool $gloed = true): void
{
    if ($gloed) {
        // Crèmekleurige gloed, zodat tekst ook over de afbeelding leesbaar blijft.
        foreach ([[9, 119], [6, 108], [3, 70]] as [$straal, $alfa]) {
            $licht = imagecolorallocatealpha($im, CREME[0], CREME[1], CREME[2], $alfa);
            for ($h = 0; $h < 16; $h++) {
                $r = $h * M_PI / 8;
                imagettftext($im, $px * .75, 0, (int) round($x + cos($r) * $straal), (int) round($y + sin($r) * $straal), $licht, $font, $tekst);
            }
        }
    }
    imagettftext($im, $px * .75, 0, (int) round($x), (int) round($y), imagecolorallocate($im, ...$kleur), $font, $tekst);
}

// Verdeelt over hoogstens twee regels en kapt pas daarna af.
function regels(string $tekst, float $px, float $max): array
{
    $kap = function (string $t) use ($px, $max): string {
        if (breedte($t, HALFVET, $px) <= $max) {
            return $t;
        }
        while ($t !== '' && breedte(rtrim($t) . '…', HALFVET, $px) > $max) {
            $t = preg_replace('/.$/us', '', $t);
        }
        return rtrim($t) . '…';
    };
    $woorden = explode(' ', $tekst);
    $n = count($woorden);
    while ($n > 1 && breedte(implode(' ', array_slice($woorden, 0, $n)), HALFVET, $px) > $max) {
        $n--;
    }
    $uit = [$kap(implode(' ', array_slice($woorden, 0, $n)))];
    if ($n < count($woorden)) {
        $uit[] = $kap(implode(' ', array_slice($woorden, $n)));
    }
    return $uit;
}

$ruw = lees('bedrag', '500');
$getal = waarde($ruw);
$bedrag = $getal === null ? $ruw : number_format($getal, floor($getal) == $getal ? 0 : 2, ',', '.');

$biljet = BILJETTEN[0];
foreach (BILJETTEN as $b) {
    if ($getal !== null && $getal >= $b['vanaf']) {
        $biljet = $b;
    }
}

$im = imagecreatefromjpeg(__DIR__ . '/achtergrond/' . $biljet['beeld'] . '.jpg');
if (!$im) {
    http_response_code(500);
    exit('Achtergrond niet gevonden');
}
imagealphablending($im, true);
$inkt = $biljet['kleur'];

$px = passend($bedrag, VET, 150, 365);
schrijf($im, $bedrag, VET, $px, 86, 168, $inkt);
schrijf($im, 'EURO', VET, 30, 86 + breedte($bedrag, VET, $px) + 18, 168 - $px * .65 + 19, $inkt);

schrijf($im, 'Project', HALFVET, 22, 92, 392, $inkt);
foreach (regels(lees('project', '-'), 39, 445) as $i => $regel) {
    schrijf($im, $regel, HALFVET, 39, 92, 432 + $i * 42, $inkt);
}
schrijf($im, 'Klant', HALFVET, 22, 92, 534, $inkt);
foreach (regels(lees('klant', '-'), 39, 475) as $i => $regel) {
    schrijf($im, $regel, HALFVET, 39, 92, 574 + $i * 42, $inkt);
}

$px = passend($bedrag, VET, 112, 330);
schrijf($im, $bedrag, VET, $px, 1062 - breedte($bedrag, VET, $px), 646, [255, 255, 255], false);

header('Content-Type: image/jpeg');
header('Content-Disposition: inline; filename="biljet.jpg"');
header('Cache-Control: public, max-age=86400');
header('X-Robots-Tag: noindex');
imagejpeg($im, null, 90);
