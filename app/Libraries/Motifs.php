<?php

namespace App\Libraries;

/**
 * Wall drawings, one per programme, in the flat style of painted school walls.
 * Every drawing stands on the line at y=120 and uses four paint classes:
 * p1 lime white, p2 turmeric yellow, p3 maroon, p4 pale wash; ln is a line.
 */
class Motifs
{
    public const NAMES = [
        'blackboard' => 'Blackboard and child', 'sewing' => 'Sewing machine', 'typewriter' => 'Typewriter', 'women' => 'Three women',
        'raised' => 'Woman with a placard', 'bottle' => 'Flower in a bottle', 'doctor' => "Doctor's bag", 'elder' => 'Elder with a stick',
        'handpump' => 'Hand pump', 'signal' => 'Traffic signal', 'tree' => 'Tree', 'scales' => 'Weighing scales',
        'dholak' => 'Drummer', 'dancer' => 'Folk dancer', 'wheel' => 'Dhamma wheel', 'books' => 'Books',
    ];

    public static function svg(string $name, string $class = ''): string
    {
        $draw = self::drawings()[$name] ?? self::drawings()['wheel'];

        return '<svg class="motif ' . esc($class, 'attr') . '" viewBox="0 0 100 120" aria-hidden="true" focusable="false">' . $draw . '</svg>';
    }

    private static function sari(int $x, string $body, string $drape, string $extra = ''): string
    {
        return "<g transform=\"translate({$x} 0)\"><path class=\"{$body}\" d=\"M0 120 L8 66 Q16 54 24 66 L32 120Z\"/>"
            . "<path class=\"{$drape}\" d=\"M4 92 L24 64 L28 90 L30 106 Z\"/><circle class=\"p4\" cx=\"16\" cy=\"46\" r=\"9\"/>"
            . "<path class=\"{$drape}\" d=\"M5 62 Q2 34 16 33 Q30 34 27 62 L23 60 Q26 41 16 40 Q6 41 9 60Z\"/><circle class=\"p3\" cx=\"16\" cy=\"42.5\" r=\"1.6\"/>{$extra}</g>";
    }

    private static function drawings(): array
    {
        static $all;

        $spokes = '';

        for ($i = 0; $i < 8; $i++) {
            $spokes .= '<path class="p1" d="M48 66 L46.5 34 L53.5 34 L52 66Z" transform="rotate(' . $i * 45 . ' 50 68)"/>';
        }

        return $all ??= [
            'blackboard' => '<path class="p2" d="M10 120 L20 78 L26 78 L18 120Z M72 120 L62 78 L56 78 L64 120Z"/><rect class="p2" x="4" y="22" width="74" height="60" rx="2"/><rect class="p3" x="9" y="27" width="64" height="50"/>'
                . '<g class="ln"><path d="M20 40h18M35 40v24M20 47q9-6 9 1t-7 4q9-1 8 6t-11 4M29 52h6"/><path d="M48 44h16M48 53h16M48 62h10"/></g>'
                . '<path class="p1" d="M74 120 L78 90 Q86 82 94 90 L98 120Z"/><circle class="p4" cx="86" cy="76" r="9"/><path class="p3" d="M77 75 Q78 65 86 65 Q95 65 95 75 Q90 70 86 70 Q81 70 77 75Z"/><path class="p1" d="M80 94 L64 78 L67 74 L86 90Z"/>',
            'sewing' => '<path class="p2" d="M6 82h88v6H6z"/><path class="ln" d="M18 88 L30 118 M30 88 L18 118 M82 88 L70 118 M70 88 L82 118 M22 108h56"/><circle class="ln" cx="50" cy="104" r="11"/><path class="ln" d="M50 93v22M39 104h22"/>'
                . '<path class="p1" d="M18 82v-7h52V56H40v10h-9V48q0-6 7-6h38q8 0 8 8v25h6v7z"/><circle class="p3" cx="84" cy="56" r="10"/><circle class="p2" cx="84" cy="56" r="4"/><path class="ln" d="M35.500 66v10"/><path class="p2" d="M48 34h8v8h-8z"/><path class="p4" d="M8 76 Q18 71 28 76 T46 77 V82 H8z"/>',
            'typewriter' => '<path class="p2" d="M8 96h84v6H8zM16 102h7v18h-7zM77 102h7v18h-7z"/><path class="p4" d="M30 34h40v28H30z"/><path class="ln dk" d="M37 42h26M37 49h20"/><rect class="p3" x="16" y="58" width="68" height="9" rx="4.500"/><path class="p1" d="M24 66h52l10 30H14z"/>'
                . '<g class="p3"><circle cx="32" cy="77" r="3"/><circle cx="41" cy="77" r="3"/><circle cx="50" cy="77" r="3"/><circle cx="59" cy="77" r="3"/><circle cx="68" cy="77" r="3"/><circle cx="28" cy="86" r="3"/><circle cx="39" cy="86" r="3"/><circle cx="50" cy="86" r="3"/><circle cx="61" cy="86" r="3"/><circle cx="72" cy="86" r="3"/></g>',
            'women'  => self::sari(0, 'p2', 'p1') . self::sari(68, 'p1', 'p2') . self::sari(34, 'p3', 'p4'),
            'raised' => '<path class="p2" d="M73 26h4v62h-4z"/><rect class="p1" x="52" y="4" width="46" height="32" rx="2"/><path class="ln dk" d="M60 14h30M60 21h30M60 28h18"/>' . self::sari(26, 'p3', 'p2', '<path class="p4" d="M24 70 L45 60 L50 50 L54 53 L49 65 L26 78Z"/>'),
            'bottle' => '<path class="p1" d="M40 62h20v10q10 5 10 16v28q0 4-4 4H34q-4 0-4-4V88q0-11 10-16z"/><path class="p3" d="M30 92h40v18H30z"/><path class="p1" d="M44 101 L50 95 L56 101 L50 107Z"/><path class="ln" d="M50 62V36"/><path class="p4" d="M50 56 Q34 56 32 44 Q48 42 50 56Z M50 50 Q64 50 67 38 Q52 37 50 50Z"/>'
                . '<g class="p2"><circle cx="50" cy="12" r="8"/><circle cx="60" cy="19" r="8"/><circle cx="56" cy="31" r="8"/><circle cx="44" cy="31" r="8"/><circle cx="40" cy="19" r="8"/></g><circle class="p3" cx="50" cy="23" r="6"/>',
            'doctor' => '<path class="ln wide" d="M36 66V56q0-6 6-6h16q6 0 6 6v10"/><rect class="p1" x="10" y="64" width="80" height="56" rx="5"/><path class="p2" d="M10 80h80v6H10z"/><circle class="p3" cx="50" cy="92" r="17"/><path class="p1" d="M50 103 Q38 94 40 87 Q45 81 50 88 Q55 81 60 87 Q62 94 50 103Z"/>',
            'elder'  => '<path class="p1" d="M26 120 L31 66 Q42 52 55 64 L64 120Z"/><path class="p3" d="M31 66 Q42 52 55 64 L58 82 L50 118 L43 118 L46 72 Z"/><circle class="p4" cx="46" cy="42" r="11"/><path class="p1" d="M35 47 Q46 68 57 47 Q57 54 52 60 Q46 65 40 60 Q35 54 35 47Z"/><path class="p2" d="M34 38 Q32 24 46 24 Q61 24 58 38 Q46 31 34 38Z"/><circle class="ln dk thin" cx="42" cy="42" r="3.500"/><circle class="ln dk thin" cx="51" cy="42" r="3.500"/>'
                . '<path class="p4" d="M52 70 L76 80 L75 86 L50 80Z"/><path class="ln wide y" d="M76 118V74q0-7 7-7"/>',
            'handpump' => '<path class="p2" d="M22 112h40v8H22z"/><path class="p1" d="M34 40h16v72H34z"/><path class="p3" d="M30 34h24v10H30z"/><path class="ln wide" d="M42 34V20"/><path class="ln wide y" d="M42 22 Q20 20 10 52"/><path class="p1" d="M50 54h20q8 0 8 8v6h-9v-4H50z"/><path class="p4" d="M73.500 72 Q82 84 73.500 87 Q65 84 73.500 72Z"/><path class="p2" d="M60 98h28l-4 22H64z"/><path class="p4" d="M60 98h28l-1 5H61z"/>',
            'signal' => '<path class="p1" d="M45 74h10v46H45z"/><path class="p2" d="M36 114h28v6H36z"/><rect class="p1" x="30" y="4" width="40" height="76" rx="6"/><rect class="p3" x="34" y="8" width="32" height="68" rx="4"/><circle class="p1" cx="50" cy="21" r="9"/><circle class="p2" cx="50" cy="42" r="9"/><circle class="p4" cx="50" cy="63" r="9"/>'
                . '<path class="p1" d="M66 118 Q64 96 82 96 Q99 97 98 112 L98 118Z"/><path class="p3" d="M80 104h18v7H80z"/>',
            'tree'   => '<path class="p3" d="M44 120 L47 70 L53 70 L57 120Z"/><path class="ln r" d="M49 88 L32 70M51 82 L68 64"/><g class="p4"><circle cx="50" cy="24" r="17"/><circle cx="28" cy="38" r="17"/><circle cx="72" cy="38" r="17"/><circle cx="34" cy="58" r="15"/><circle cx="66" cy="58" r="15"/><circle cx="50" cy="46" r="18"/></g>'
                . '<g class="p2"><circle cx="50" cy="22" r="4"/><circle cx="29" cy="38" r="4"/><circle cx="71" cy="36" r="4"/><circle cx="38" cy="58" r="4"/><circle cx="64" cy="59" r="4"/><circle cx="50" cy="42" r="4"/></g>',
            'scales' => '<path class="p2" d="M30 112h40v8H30zM46 34h8v78h-8z"/><path class="p1" d="M10 34h80v6H10z"/><circle class="p3" cx="50" cy="28" r="9"/><path class="ln" d="M20 40 L8 78 M20 40 L32 78 M80 40 L68 68 M80 40 L92 68"/><path class="p1" d="M3 78h34q-3 14-17 14T3 78zM63 68h34q-3 14-17 14T63 68z"/><path class="p4" d="M10 78q0-14 10-14t10 14z"/><path class="p3" d="M72 54h16v14H72z"/>',
            'dholak' => '<path class="p1" d="M34 120 L38 64 Q50 52 62 64 L66 120Z"/><circle class="p4" cx="50" cy="42" r="11"/><path class="p2" d="M36 40 Q35 26 50 25 Q66 26 64 40 Q50 33 36 40Z"/><circle class="p3" cx="50" cy="25" r="4"/><path class="p2" d="M22 74 Q50 62 78 74 V100 Q50 112 22 100Z"/><path class="ln r" d="M30 74 L40 104 L50 71 L60 104 L70 74"/><ellipse class="p3" cx="22" cy="87" rx="6" ry="13"/><ellipse class="p3" cx="78" cy="87" rx="6" ry="13"/>'
                . '<path class="p4" d="M38 64 L14 80 L18 87 L42 74Z M62 64 L86 80 L82 87 L58 74Z"/>',
            'dancer' => '<path class="p3" d="M50 66 Q70 84 92 104 Q82 118 70 110 Q60 122 50 112 Q40 122 30 110 Q18 118 8 104 Q30 84 50 66Z"/><path class="p2" d="M12 100 Q20 110 30 103 Q40 114 50 105 Q60 114 70 103 Q80 110 88 100 L92 104 Q82 118 70 110 Q60 122 50 112 Q40 122 30 110 Q18 118 8 104Z"/><path class="p1" d="M40 72 L42 50 H58 L60 72Z"/><circle class="p4" cx="50" cy="34" r="10"/><path class="p2" d="M39 38 Q37 21 50 20 Q63 21 61 38 Q58 27 50 27 Q42 27 39 38Z"/>'
                . '<path class="p4" d="M43 50 L22 40 L26 16 L31 17 L29 36 L46 44Z M57 50 L78 56 L90 38 L86 35 L76 48 L58 43Z"/><path class="ln" d="M42 112v8M58 112v8"/>',
            'wheel' => $spokes . '<circle class="ln y hub" cx="50" cy="68" r="38"/><circle class="p2" cx="50" cy="68" r="9"/><circle class="p3" cx="50" cy="68" r="4"/><path class="p1" d="M28 112h44v8H28z"/>',
            'books' => '<path class="p3" d="M10 104h76v16H10z"/><path class="p4" d="M16 108h70v8H16z"/><path class="p2" d="M18 86h72v18H18z"/><path class="p1" d="M24 91h66v8H24z"/><path class="p1" d="M50 82 Q34 66 8 72 V40 Q34 36 50 50 Q66 36 92 40 V72 Q66 66 50 82Z"/><path class="ln dk" d="M50 50v30M18 50q14-2 24 6M18 60q14-2 24 6M82 50q-14-2-24 6M82 60q-14-2-24 6"/>',
        ];
    }
}
