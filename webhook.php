<?php
/**
 * MONOCHROME POD Store - Printful Webhook Handler
 * 
 * This file handles incoming webhooks from Snipcart and forwards orders
 * to Printful for fulfillment.
 * 
 * SETUP:
 * 1. Configure this file at a publicly accessible URL (e.g., https://yourdomain.com/webhook.php)
 * 2. Add your webhook URL to Snipcart dashboard under Webhooks
 * 3. Set environment variables or update the constants below
 * 
 * REQUIRED ENVIRONMENT VARIABLES:
 * - PRINTFUL_API_KEY: Your Printful API key
 * - SNIPCART_WEBHOOK_SECRET: Secret for validating Snipcart webhooks (optional)
 */

// Configuration
define('PRINTFUL_API_URL', 'https://api.printful.com/');
define('LOG_FILE', __DIR__ . '/logs/webhook.log');

// Ensure logs directory exists
if (!file_exists(__DIR__ . '/logs')) {
    mkdir(__DIR__ . '/logs', 0755, true);
}

/**
 * Log webhook events
 */
function logWebhook($message, $data = null) {
    $timestamp = date('Y-m-d H:i:s');
    $logEntry = "[{$timestamp}] {$message}";
    
    if ($data !== null) {
        $logEntry .= ' ' . json_encode($data, JSON_PRETTY_PRINT);
    }
    
    file_put_contents(LOG_FILE, $logEntry . "\n", FILE_APPEND);
}

/**
 * Get API key from environment or constant
 */
function getPrintfulApiKey() {
    return getenv('PRINTFUL_API_KEY') ?: 'YOUR_PRINTFUL_API_KEY';
}

/**
 * Validate webhook signature (optional but recommended)
 */
function validateSignature($payload, $signature, $secret) {
    if (empty($secret)) {
        return true; // Skip validation if no secret configured
    }
    
    $expectedSignature = hash_hmac('sha256', $payload, $secret);
    return hash_equals($expectedSignature, $signature);
}

/**
 * Send order to Printful
 */
function sendToPrintful($orderData) {
    $apiKey = getPrintfulApiKey();
    
    $payload = [
        'external_id' => $orderData['token'] ?? uniqid('order_'),
        'shipping' => 'STANDARD', // Change as needed
        'recipient' => [
            'name' => trim(($orderData['shippingAddress']['firstName'] ?? '') . ' ' . ($orderData['shippingAddress']['lastName'] ?? '')),
            'address1' => $orderData['shippingAddress']['address1'] ?? '',
            'address2' => $orderData['shippingAddress']['address2'] ?? '',
            'city' => $orderData['shippingAddress']['city'] ?? '',
            'state_code' => $orderData['shippingAddress']['province'] ?? '',
            'country_code' => $orderData['shippingAddress']['country'] ?? 'US',
            'zip' => $orderData['shippingAddress']['postalCode'] ?? '',
            'email' => $orderData['email'] ?? '',
            'phone' => $orderData['shippingAddress']['phone'] ?? ''
        ],
        'items' => []
    ];
    
    // Map Snipcart items to Printful items
    foreach (($orderData['items'] ?? []) as $item) {
        $printfulItem = [
            'external_id' => $item['id'],
            'quantity' => $item['quantity'],
            'variant_id' => getPrintfulVariantId($item['id']),
        ];
        
        // Add custom options (size, color) as print files if needed
        if (!empty($item['customFields'])) {
            foreach ($item['customFields'] as $field) {
                // Map custom fields to Printful options
                // Adjust this based on your product configuration
                $printfulItem['options'][] = [
                    'id' => $field['name'],
                    'value' => $field['value']
                ];
            }
        }
        
        $payload['items'][] = $printfulItem;
    }
    
    // Make API request
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => PRINTFUL_API_URL . 'orders',
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . $apiKey,
            'Content-Type: application/json'
        ]
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        logWebhook('Printful API Error', ['error' => $error]);
        return false;
    }
    
    logWebhook('Printful API Response', [
        'code' => $httpCode,
        'response' => json_decode($response, true)
    ]);
    
    return $httpCode >= 200 && $httpCode < 300;
}

/**
 * Map Snipcart product ID to Printful variant ID
 * Update this function with your actual product mappings
 */
function getPrintfulVariantId($snipcartProductId) {
    // Product ID mapping - customize this array with your actual Printful variant IDs
    $mapping = [
        'essential-tee-black' => 'variant_id_for_essential_tee',
        'essential-tee-white' => 'variant_id_for_essential_tee_white',
        'premium-hoodie' => 'variant_id_for_hoodie',
        'zip-hoodie' => 'variant_id_for_zip_hoodie',
        'classic-cap' => 'variant_id_for_cap',
        'premium-beanie' => 'variant_id_for_beanie',
        'long-sleeve-tee' => 'variant_id_for_long_sleeve',
        'dad-hat' => 'variant_id_for_dad_hat',
        'crewneck-sweatshirt' => 'variant_id_for_crewneck'
    ];
    
    return $mapping[$snipcartProductId] ?? 'default_variant_id';
}

/**
 * Handle Snipcart order.completed webhook
 */
function handleOrderCompleted($orderData) {
    logWebhook('Order Completed', $orderData);
    
    // Send to Printful for fulfillment
    $result = sendToPrintful($orderData);
    
    if ($result) {
        logWebhook('Order sent to Printful successfully', ['token' => $orderData['token']]);
        return true;
    } else {
        logWebhook('Failed to send order to Printful', ['token' => $orderData['token']]);
        return false;
    }
}

// Main execution
try {
    // Only accept POST requests
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Method not allowed');
    }
    
    // Get raw payload
    $payload = file_get_contents('php://input');
    $data = json_decode($payload, true);
    
    if (!$data) {
        http_response_code(400);
        exit('Invalid JSON payload');
    }
    
    // Validate webhook secret (if configured)
    $webhookSecret = getenv('SNIPCART_WEBHOOK_SECRET');
    $signature = $_SERVER['HTTP_X_SNIPCART_SIGNATURE'] ?? '';
    
    if (!validateSignature($payload, $signature, $webhookSecret)) {
        logWebhook('Invalid webhook signature');
        http_response_code(401);
        exit('Invalid signature');
    }
    
    // Handle different webhook events
    $eventName = $_SERVER['HTTP_X_SNIPCART_EVENT_NAME'] ?? $data['eventName'] ?? 'unknown';
    
    logWebhook("Received webhook: {$eventName}", $data);
    
    switch ($eventName) {
        case 'order.completed':
            handleOrderCompleted($data);
            break;
            
        case 'order.status.changed':
            // Handle status changes (cancelled, etc.)
            logWebhook('Order status changed', $data);
            break;
            
        case 'order.payment.status.changed':
            // Handle payment status changes
            logWebhook('Order payment status changed', $data);
            break;
            
        default:
            logWebhook("Unhandled event: {$eventName}", $data);
    }
    
    // Respond with success
    http_response_code(200);
    echo json_encode(['status' => 'success']);
    
} catch (Exception $e) {
    logWebhook('Error processing webhook', ['error' => $e->getMessage()]);
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}