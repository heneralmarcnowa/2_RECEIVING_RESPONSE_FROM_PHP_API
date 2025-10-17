<?php
header('Content-Type: application/json');

// Get the JSON input
$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid or missing JSON input']);
    exit;
}

// Extract the data from the input
$snack = $input['snack'] ?? '';
$price = filter_var($input['price'] ?? 0, FILTER_VALIDATE_FLOAT);
$quantity = filter_var($input['quantity'] ?? 0, FILTER_VALIDATE_INT);
$cash = filter_var($input['cash'] ?? 0, FILTER_VALIDATE_FLOAT);

// Validate the data
if ($snack === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Snack name is required']);
    exit;
}

if ($price === false || $price <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid price']);
    exit;
}

if ($quantity === false || $quantity <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid quantity']);
    exit;
}

if ($cash === false || $cash <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid cash amount']);
    exit;
}

// Calculate the total cost
$total_cost = $price * $quantity;

// Check if the cash is enough
if ($cash < $total_cost) {
    http_response_code(200);
    echo json_encode([
        'success' => false, 
        'message' => "Insufficient cash. You need ₱" . $total_cost . " for this purchase."
    ]);
    exit;
}

// Calculate the change
$change = $cash - $total_cost;

// Return the successful response
echo json_encode([
    'success' => true,
    'snack' => $snack,
    'price' => $price,
    'quantity' => $quantity,
    'total_cost' => $total_cost,
    'cash' => $cash,
    'change' => $change
]);
exit;
