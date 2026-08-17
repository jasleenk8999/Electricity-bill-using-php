<?php
/* ============================================
   Electricity Bill Calculation Logic
   Author: Jasleen Kaur Multani (12410014)
   
   Tariff:
   - First 50 units   → ₹3.50/unit
   - Next 100 units   → ₹4.00/unit
   - Next 100 units   → ₹5.20/unit
   - Above 250 units  → ₹6.50/unit
   ============================================ */

function calculateBill($units) {
    $bill = 0.0;

    if ($units <= 50) {
        $bill = $units * 3.50;
    } else if ($units <= 150) {
        $bill = (50 * 3.50) + (($units - 50) * 4.00);
    } else if ($units <= 250) {
        $bill = (50 * 3.50) + (100 * 4.00) + (($units - 150) * 5.20);
    } else {
        $bill = (50 * 3.50) + (100 * 4.00) + (100 * 5.20) + (($units - 250) * 6.50);
    }

    return $bill;
}

function getSlabBreakdown($units) {
    $breakdown = array();

    // Slab 1: First 50 units @ ₹3.50
    $slab1_units = min($units, 50);
    $slab1_amount = $slab1_units * 3.50;
    $breakdown[] = array('slab' => 'First 50 units', 'rate' => 3.50, 'units' => $slab1_units, 'amount' => $slab1_amount);

    // Slab 2: Next 100 units @ ₹4.00
    $slab2_units = ($units > 50) ? min($units - 50, 100) : 0;
    $slab2_amount = $slab2_units * 4.00;
    $breakdown[] = array('slab' => 'Next 100 units', 'rate' => 4.00, 'units' => $slab2_units, 'amount' => $slab2_amount);

    // Slab 3: Next 100 units @ ₹5.20
    $slab3_units = ($units > 150) ? min($units - 150, 100) : 0;
    $slab3_amount = $slab3_units * 5.20;
    $breakdown[] = array('slab' => 'Next 100 units', 'rate' => 5.20, 'units' => $slab3_units, 'amount' => $slab3_amount);

    // Slab 4: Above 250 units @ ₹6.50
    $slab4_units = ($units > 250) ? ($units - 250) : 0;
    $slab4_amount = $slab4_units * 6.50;
    $breakdown[] = array('slab' => 'Above 250 units', 'rate' => 6.50, 'units' => $slab4_units, 'amount' => $slab4_amount);

    return $breakdown;
}
?>
