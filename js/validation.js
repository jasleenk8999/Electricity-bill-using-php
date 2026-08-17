/* ============================================
   Electricity Bill Calculator - jQuery Validation & Calculation
   Author: Jasleen Kaur Multani (12410014)

   This script handles:
   1. Client-side form validation using jQuery
   2. Bill calculation (mirrors the PHP logic in includes/calculate.php)
   ============================================ */

$(document).ready(function() {

    // Bill calculation function (same logic as PHP)
    function calculateBill(units) {
        var bill = 0.0;
        if (units <= 50) {
            bill = units * 3.50;
        } else if (units <= 150) {
            bill = (50 * 3.50) + ((units - 50) * 4.00);
        } else if (units <= 250) {
            bill = (50 * 3.50) + (100 * 4.00) + ((units - 150) * 5.20);
        } else {
            bill = (50 * 3.50) + (100 * 4.00) + (100 * 5.20) + ((units - 250) * 6.50);
        }
        return bill;
    }

    // Get slab-wise breakdown
    function getBreakdown(units) {
        var slabs = [];

        var s1Units = Math.min(units, 50);
        slabs.push({ slab: 'First 50 units', rate: 3.50, units: s1Units, amount: s1Units * 3.50 });

        var s2Units = (units > 50) ? Math.min(units - 50, 100) : 0;
        slabs.push({ slab: 'Next 100 units', rate: 4.00, units: s2Units, amount: s2Units * 4.00 });

        var s3Units = (units > 150) ? Math.min(units - 150, 100) : 0;
        slabs.push({ slab: 'Next 100 units', rate: 5.20, units: s3Units, amount: s3Units * 5.20 });

        var s4Units = (units > 250) ? (units - 250) : 0;
        slabs.push({ slab: 'Above 250 units', rate: 6.50, units: s4Units, amount: s4Units * 6.50 });

        return slabs;
    }

    // Client-side validation using jQuery
    $('#billForm').on('submit', function(e) {
        e.preventDefault(); // Always prevent default for JS-based processing

        var unitsVal = $('#units').val().trim();
        var isValid = true;

        // Validation: Check if empty
        if (unitsVal === '') {
            $('#unitsError').text("Please enter the number of units consumed.").show();
            $('#units').addClass('is-invalid');
            isValid = false;
        }
        // Validation: Check if valid number and non-negative
        else if (isNaN(unitsVal) || parseFloat(unitsVal) < 0) {
            $('#unitsError').text("Please enter a valid positive number.").show();
            $('#units').addClass('is-invalid');
            isValid = false;
        }
        else {
            $('#unitsError').hide();
            $('#units').removeClass('is-invalid').addClass('is-valid');
        }

        if (!isValid) {
            $('#resultBox').addClass('d-none');
            return;
        }

        // Calculate bill
        var units = parseFloat(unitsVal);
        var totalBill = calculateBill(units);
        var breakdown = getBreakdown(units);

        // Populate breakdown table
        var tbody = '';
        $.each(breakdown, function(i, slab) {
            tbody += '<tr>';
            tbody += '<td>' + slab.slab + '</td>';
            tbody += '<td>' + slab.rate.toFixed(2) + '</td>';
            tbody += '<td>' + slab.units.toFixed(2) + '</td>';
            tbody += '<td>' + slab.amount.toFixed(2) + '</td>';
            tbody += '</tr>';
        });
        $('#breakdownBody').html(tbody);

        // Populate totals
        $('#totalUnits').text(units.toFixed(2) + ' kWh');
        $('#totalBill').text('Total Bill: ₹' + totalBill.toFixed(2));

        // Show result
        $('#resultBox').removeClass('d-none');
        $('#errorAlert').addClass('d-none');
    });

    // Clear error styling on input change
    $('#units').on('input', function() {
        $(this).removeClass('is-invalid');
        $('#unitsError').hide();
    });
});
