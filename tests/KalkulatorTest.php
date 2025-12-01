<?php
use PHPUnit\Framework\TestCase;

// Pastikan Kalkulator class di-load, bisa via autoloading Composer atau require.
// Asumsi sudah ada di autoload files composer.json
class KalkulatorTest extends TestCase
{
    public function testPenambahanAngkaPositif()
    {
        $kalkulator = new Kalkulator();
        $this->assertEquals(5, $kalkulator->tambah(2, 3), "Seharusnya 2 + 3 = 5");
    }

    public function testPerkalian()
    {
        $kalkulator = new Kalkulator();
        $this->assertEquals(6, $kalkulator->kali(2, 3), "Seharusnya 2 * 3 = 6");
    }
}
?>