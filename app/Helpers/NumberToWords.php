<?php

class NumberToWords
{
    public static function convert($number)
    {
        $words = array(
            0 => '', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four', 5 => 'Five',
            6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine', 10 => 'Ten',
            11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen', 14 => 'Fourteen', 15 => 'Fifteen',
            16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen', 19 => 'Nineteen', 20 => 'Twenty',
            30 => 'Thirty', 40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty', 70 => 'Seventy',
            80 => 'Eighty', 90 => 'Ninety'
        );

        if ($number == 0) return 'Zero';

        $result = '';
        
        // Crores
        if ($number >= 10000000) {
            $crores = intval($number / 10000000);
            $result .= self::convertHundreds($crores, $words) . ' Crore ';
            $number %= 10000000;
        }

        // Lakhs
        if ($number >= 100000) {
            $lakhs = intval($number / 100000);
            $result .= self::convertHundreds($lakhs, $words) . ' Lakh ';
            $number %= 100000;
        }

        // Thousands
        if ($number >= 1000) {
            $thousands = intval($number / 1000);
            $result .= self::convertHundreds($thousands, $words) . ' Thousand ';
            $number %= 1000;
        }

        // Hundreds
        if ($number >= 100) {
            $hundreds = intval($number / 100);
            $result .= $words[$hundreds] . ' Hundred ';
            $number %= 100;
        }

        // Tens and units
        if ($number >= 20) {
            $tens = intval($number / 10) * 10;
            $result .= $words[$tens] . ' ';
            $number %= 10;
        }

        if ($number > 0) {
            $result .= $words[$number] . ' ';
        }

        return trim($result) . ' Rupees Only';
    }

    private static function convertHundreds($number, $words)
    {
        $result = '';
        
        if ($number >= 100) {
            $hundreds = intval($number / 100);
            $result .= $words[$hundreds] . ' Hundred ';
            $number %= 100;
        }

        if ($number >= 20) {
            $tens = intval($number / 10) * 10;
            $result .= $words[$tens] . ' ';
            $number %= 10;
        }

        if ($number > 0) {
            $result .= $words[$number] . ' ';
        }

        return trim($result);
    }
}