<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-03
 * Task:       Week 02 - Exercise C (bonus): "Prime Numbers"
 *             isPrime() + a 5-column grid of the primes from 1 to 100.
 */

/**
 * Return true if $n is a prime number.
 * Only divisors up to sqrt($n) need to be checked.
 */
function isPrime($n)
{
    if ($n < 2) {
        return false;
    }
    for ($i = 2; $i <= sqrt($n); $i++) {
        if ($n % $i === 0) {
            return false;
        }
    }
    return true;
}

// Collect every prime from 1 to 100
$primes = [];
for ($number = 1; $number <= 100; $number++) {
    if (isPrime($number)) {
        $primes[] = $number;
    }
}

// Bonus: a prime is a twin prime if p - 2 or p + 2 is also prime
function isTwinPrime($p)
{
    return isPrime($p) && (isPrime($p - 2) || isPrime($p + 2));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Numbers 1-100</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 480px; margin: 40px auto; padding: 0 16px; color: #333; }
        .grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 8px; }
        .cell { border: 1px solid #ced4da; border-radius: 6px; padding: 12px 0; text-align: center; font-size: 1.1em; background: #f8f9fa; }
        .twin { color: #e03131; font-weight: bold; border-color: #e03131; }
    </style>
</head>
<body>
    <h1>Prime Numbers from 1 to 100</h1>
    <p>Total primes found: <strong><?php echo count($primes); ?></strong></p>

    <div class="grid">
        <?php foreach ($primes as $p): ?>
            <div class="cell <?php echo isTwinPrime($p) ? 'twin' : ''; ?>"><?php echo $p; ?></div>
        <?php endforeach; ?>
    </div>

    <p><span style="color:#e03131;font-weight:bold;">Red</span> numbers are twin primes (they have another prime 2 away, e.g. 3 &amp; 5, 11 &amp; 13).</p>
</body>
</html>
