<?php
/**
 * AI Helper - Chatbot & Appointment Suggestions
 * Land Surveying Services Portal System
 */

class AIHelper {

    private static $responses = [
        'greeting' => [
            "Hello! Welcome to Land Surveying Portal. How can I assist you today?",
            "Hi there! I'm your AI assistant. I can help you with appointments, services, and more!",
            "Welcome! I'm here to help you with all your land surveying needs."
        ],
        'appointment' => [
            "I can help you book an appointment! Please go to the 'Book Appointment' section and I'll suggest the best available slots for you.",
            "To book an appointment, click on 'Book Appointment' in your dashboard. I'll automatically suggest the best engineer and time slot for your needs.",
            "Booking an appointment is easy! Head to the calendar section and I'll show you all available slots."
        ],
        'services' => [
            "We offer a wide range of surveying services including: Boundary Survey, Topographic Survey, Construction Layout, Subdivision Survey, Route Survey, Hydrographic Survey, Geodetic Survey, and As-Built Survey.",
            "Our services include boundary determination, topographic mapping, construction layout, subdivision surveys, and more. Which service are you interested in?",
            "We provide professional land surveying services. Our most popular services are Boundary Survey and Topographic Survey. Would you like more details?"
        ],
        'payment' => [
            "We accept GCash, Bank Transfer, Cash, Credit Card, and PayPal. You can submit your payment proof through the Payment section in your dashboard.",
            "Payment can be made via GCash, bank transfer, or credit card. After payment, upload your proof of payment for verification.",
            "To submit payment, go to your dashboard and click 'Submit Payment'. You can upload your payment proof there."
        ],
        'engineer' => [
            "You can browse our engineers in the 'View Engineers' section. Each engineer has a profile with ratings, specializations, and availability.",
            "Our engineers are licensed geodetic engineers with years of experience. You can view their profiles, ratings, and book directly from their profile page.",
            "We have highly qualified engineers specializing in various survey types. Check the Engineers section to find the right one for your project."
        ],
        'status' => [
            "You can track your appointment status in the 'Track Status' section of your dashboard. You'll see real-time updates from your assigned engineer.",
            "To check your appointment status, go to 'Track Status' in your dashboard. Your engineer will update the progress regularly.",
            "Your appointment status is updated in real-time. Visit the Track Status page to see the latest updates."
        ],
        'pricing' => [
            "Our pricing varies by service type. Boundary Survey starts at ₱5,000, Topographic Survey at ₱8,000, and Construction Layout at ₱6,000. Contact us for a detailed quote.",
            "Service prices range from ₱5,000 to ₱25,000 depending on the type and complexity. Book an appointment for a detailed assessment.",
            "Pricing depends on the service and project scope. Our engineers will provide a detailed quote after the initial assessment."
        ],
        'contact' => [
            "You can contact us through the messaging system in your dashboard, or reach us at our office. Our team is available Monday to Saturday, 8AM to 5PM.",
            "Feel free to send a message through the chat system. You can also call our office or send an email.",
            "Our support team is available to help! Use the chat feature to send us a message anytime."
        ],
        'default' => [
            "I understand you need assistance. Could you please provide more details about your inquiry?",
            "Thank you for your message! For specific concerns, please use the contact form or chat with our support team.",
            "I'm here to help! Could you clarify what you need assistance with? I can help with appointments, services, payments, and more.",
            "That's a great question! For detailed assistance, please contact our support team or browse our FAQ section."
        ]
    ];

    /**
     * Generate AI response based on user message
     */
    public static function generateResponse($message) {
        $message = strtolower(trim($message));

        // Check for keywords and return appropriate response
        if (self::containsKeywords($message, ['hello', 'hi', 'hey', 'good morning', 'good afternoon', 'good evening', 'greetings'])) {
            return self::getRandomResponse('greeting');
        }

        if (self::containsKeywords($message, ['appointment', 'book', 'schedule', 'reserve', 'booking'])) {
            return self::getRandomResponse('appointment');
        }

        if (self::containsKeywords($message, ['service', 'survey', 'boundary', 'topographic', 'construction', 'subdivision', 'geodetic', 'hydrographic'])) {
            return self::getRandomResponse('services');
        }

        if (self::containsKeywords($message, ['payment', 'pay', 'gcash', 'bank', 'transfer', 'receipt', 'proof'])) {
            return self::getRandomResponse('payment');
        }

        if (self::containsKeywords($message, ['engineer', 'surveyor', 'professional', 'expert', 'staff'])) {
            return self::getRandomResponse('engineer');
        }

        if (self::containsKeywords($message, ['status', 'track', 'progress', 'update', 'where', 'when'])) {
            return self::getRandomResponse('status');
        }

        if (self::containsKeywords($message, ['price', 'cost', 'fee', 'rate', 'how much', 'pricing', 'charge'])) {
            return self::getRandomResponse('pricing');
        }

        if (self::containsKeywords($message, ['contact', 'reach', 'call', 'email', 'phone', 'support', 'help'])) {
            return self::getRandomResponse('contact');
        }

        return self::getRandomResponse('default');
    }

    /**
     * Suggest appointment slots based on service type
     */
    public static function suggestSlots($service_type, $available_slots) {
        if (empty($available_slots)) {
            return "I couldn't find available slots for the selected date. Please try a different date or I can suggest the next available date.";
        }

        $suggestions = [];
        foreach (array_slice($available_slots, 0, 3) as $slot) {
            $suggestions[] = date('h:i A', strtotime($slot['start_time'])) . ' - ' . date('h:i A', strtotime($slot['end_time']));
        }

        $serviceMessages = [
            'Boundary Survey' => 'For a Boundary Survey, morning slots (8AM-12PM) are recommended for better accuracy.',
            'Topographic Survey' => 'Topographic surveys work best in full-day slots for comprehensive coverage.',
            'Construction Layout' => 'Early morning slots are ideal for Construction Layout to avoid site traffic.',
            'default' => 'Based on your service type, here are the recommended time slots:'
        ];

        $message = $serviceMessages[$service_type] ?? $serviceMessages['default'];
        $message .= "\n\nAvailable slots:\n• " . implode("\n• ", $suggestions);

        return $message;
    }

    private static function containsKeywords($message, $keywords) {
        foreach ($keywords as $keyword) {
            if (strpos($message, $keyword) !== false) {
                return true;
            }
        }
        return false;
    }

    private static function getRandomResponse($category) {
        $responses = self::$responses[$category] ?? self::$responses['default'];
        return $responses[array_rand($responses)];
    }
}
