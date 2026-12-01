<?php
/**
 * Tekent een SVG-illustratie van een product in de gekozen kleur.
 * Tijdelijke vervanging voor echte productfoto's.
 */
function product_visual(array $product, ?string $colorName = null, string $class = ''): string
{
    static $n = 0;
    $id = 'pv' . (++$n);

    $colors = $product['colors'];
    $colorName = ($colorName !== null && isset($colors[$colorName])) ? $colorName : array_key_first($colors);
    $c  = $colors[$colorName];
    $l  = shade($c, 0.5);
    $d  = shade($c, -0.4);
    $dd = shade($c, -0.65);
    $g  = "url(#{$id}g)";
    $r  = "url(#{$id}r)";

    switch ($product['shape']) {
        case 'vase':
            $p = 'M150 345 C125 300 118 250 134 200 C150 150 118 112 140 72 L260 72 C282 112 250 150 266 200 C282 250 275 300 250 345 Z';
            $art = "<path d=\"$p\" fill=\"$g\"/>"
                 . "<path d=\"$p\" fill=\"url(#{$id}s)\" opacity=\".35\"/>"
                 . "<ellipse cx=\"200\" cy=\"72\" rx=\"60\" ry=\"12\" fill=\"$dd\"/>"
                 . "<ellipse cx=\"200\" cy=\"72\" rx=\"60\" ry=\"12\" fill=\"none\" stroke=\"$l\" stroke-width=\"3\"/>";
            $clip = "<path d=\"$p\"/>";
            break;

        case 'planter':
            $left  = '90,130 145,165 160,345 115,320';
            $mid   = '145,165 255,165 240,345 160,345';
            $right = '255,165 310,130 285,320 240,345';
            $top   = '90,130 145,95 255,95 310,130 255,165 145,165';
            $hole  = '115,130 155,108 245,108 285,130 245,152 155,152';
            $art = "<polygon points=\"$left\" fill=\"$c\"/><polygon points=\"$mid\" fill=\"$g\"/>"
                 . "<polygon points=\"$right\" fill=\"$d\"/><polygon points=\"$top\" fill=\"$l\"/>"
                 . "<polygon points=\"$hole\" fill=\"$dd\"/>";
            $clip = "<polygon points=\"$left\"/><polygon points=\"$mid\"/><polygon points=\"$right\"/>";
            break;

        case 'sphere':
            $art = "<rect x=\"180\" y=\"52\" width=\"40\" height=\"34\" rx=\"6\" fill=\"$dd\"/>"
                 . "<circle cx=\"200\" cy=\"205\" r=\"125\" fill=\"$r\"/>"
                 . "<circle cx=\"200\" cy=\"205\" r=\"125\" fill=\"none\" stroke=\"$l\" stroke-opacity=\".5\" stroke-width=\"2\"/>";
            $clip = "<circle cx=\"200\" cy=\"205\" r=\"125\"/>";
            break;

        case 'stand':
            $p = 'M80 330 L320 330 L320 300 L165 300 L262 92 L236 80 L120 300 L80 300 Z';
            $art = "<path d=\"$p\" fill=\"$dd\" transform=\"translate(16 -12)\"/>"
                 . "<path d=\"$p\" fill=\"$g\"/>"
                 . "<rect x=\"270\" y=\"282\" width=\"50\" height=\"18\" rx=\"4\" fill=\"$d\"/>";
            $clip = "<path d=\"$p\"/>";
            break;

        case 'gear':
            $body = 'M200 98 a102 102 0 1 0 0.1 0 Z M200 168 a32 32 0 1 1 -0.1 0 Z';
            $art = "<g transform=\"translate(14 -10)\"><circle cx=\"200\" cy=\"200\" r=\"116\" fill=\"none\" stroke=\"$dd\" stroke-width=\"30\" stroke-dasharray=\"18 18.43\"/>"
                 . "<path d=\"$body\" fill=\"$dd\" fill-rule=\"evenodd\"/></g>"
                 . "<circle cx=\"200\" cy=\"200\" r=\"116\" fill=\"none\" stroke=\"$c\" stroke-width=\"30\" stroke-dasharray=\"18 18.43\"/>"
                 . "<path d=\"$body\" fill=\"$g\" fill-rule=\"evenodd\"/>";
            $clip = "<path d=\"$body\" clip-rule=\"evenodd\"/>";
            break;

        case 'ring':
            $body = 'M200 85 a115 115 0 1 0 0.1 0 Z M200 150 a50 50 0 1 1 -0.1 0 Z';
            $art = "<path d=\"$body\" fill=\"$dd\" fill-rule=\"evenodd\" transform=\"translate(14 -10)\"/>"
                 . "<path d=\"$body\" fill=\"$g\" fill-rule=\"evenodd\"/>"
                 . "<circle cx=\"200\" cy=\"200\" r=\"82\" fill=\"none\" stroke=\"$l\" stroke-opacity=\".35\" stroke-width=\"2\"/>";
            $clip = "<path d=\"$body\" clip-rule=\"evenodd\"/>";
            break;

        case 'plate':
            $art = "<rect x=\"64\" y=\"140\" width=\"272\" height=\"120\" rx=\"20\" fill=\"$dd\" transform=\"translate(14 -10)\"/>"
                 . "<rect x=\"64\" y=\"140\" width=\"272\" height=\"120\" rx=\"20\" fill=\"$g\"/>"
                 . "<text x=\"200\" y=\"215\" text-anchor=\"middle\" font-family=\"Inter, sans-serif\" font-size=\"40\" font-weight=\"700\" fill=\"$l\">Jouw naam</text>";
            $clip = "<rect x=\"64\" y=\"140\" width=\"272\" height=\"120\" rx=\"20\"/>";
            break;

        case 'cube':
        default:
            $top   = '200,90 300,145 200,200 100,145';
            $left  = '100,145 200,200 200,320 100,265';
            $right = '200,200 300,145 300,265 200,320';
            $art = "<polygon points=\"$top\" fill=\"$l\"/><polygon points=\"$left\" fill=\"$c\"/><polygon points=\"$right\" fill=\"$d\"/>"
                 . "<circle cx=\"200\" cy=\"145\" r=\"22\" fill=\"$d\" transform=\"matrix(1 0 0 .55 0 65)\"/>";
            $clip = "<polygon points=\"$left\"/><polygon points=\"$right\"/>";
            break;
    }

    $label = e($product['name'] . ' in de kleur ' . $colorName);
    $cls = e(trim('product-visual ' . $class));

    return <<<SVG
<svg class="$cls" viewBox="0 0 400 400" role="img" aria-label="$label" xmlns="http://www.w3.org/2000/svg">
<defs>
<linearGradient id="{$id}g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="$l"/><stop offset=".45" stop-color="$c"/><stop offset="1" stop-color="$d"/></linearGradient>
<radialGradient id="{$id}r" cx=".35" cy=".3" r=".8"><stop offset="0" stop-color="#ffffff"/><stop offset=".25" stop-color="$l"/><stop offset=".7" stop-color="$c"/><stop offset="1" stop-color="$d"/></radialGradient>
<linearGradient id="{$id}s" x1="0" y1="0" x2="1" y2=".4" spreadMethod="repeat" gradientUnits="userSpaceOnUse" gradientTransform="scale(40)"><stop offset="0" stop-color="#fff" stop-opacity="0"/><stop offset=".5" stop-color="#fff" stop-opacity=".5"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></linearGradient>
<pattern id="{$id}l" width="400" height="5" patternUnits="userSpaceOnUse"><rect width="400" height="1" fill="#000" opacity=".16"/></pattern>
<radialGradient id="{$id}sh"><stop offset="0" stop-color="#000" stop-opacity=".55"/><stop offset="1" stop-color="#000" stop-opacity="0"/></radialGradient>
<clipPath id="{$id}c">$clip</clipPath>
</defs>
<ellipse cx="200" cy="355" rx="140" ry="20" fill="url(#{$id}sh)"/>
$art
<rect width="400" height="400" fill="url(#{$id}l)" clip-path="url(#{$id}c)"/>
</svg>
SVG;
}
