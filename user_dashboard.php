<?php
// user_dashboard.php

// Task 1: Profile & Dynamic Messages (Ternaries)
$username = "Rhain";  // Username
$role = "admin";      // User role (could also be "moderator", "member", or "guest")
$isActive = true;     // User status: true if active, false if inactive
$premium = true;      // Whether the user has premium access
$lastLoginDaysAgo = 3; // Number of days since the user last logged in

// Ternary to display dynamic welcome message based on role
$welcomeMessage = ($role == "admin") ? "Welcome, Admin!" : "Welcome, $username!";

// Ternary to display last login message based on days since last login
$lastLoginMessage = ($lastLoginDaysAgo <= 1) ? "You last logged in today." : "You last logged in $lastLoginDaysAgo days ago.";

echo "$welcomeMessage\n";
echo "$lastLoginMessage\n";

// Task 2: Feature Access (If / Else If / Else)
if (!$isActive) {
    echo "Your account is inactive. Please contact support.\n";
} else {
    // Else-if chain to check user role and display appropriate features
    if ($role == "administrator") {
        echo "You have full administrative privileges.\n";
    } elseif ($role == "moderator") {
        echo "You have moderator privileges.\n";
        if ($premium) {
            echo "As a premium member, you also have extra tools.\n";
        }
    } elseif ($role == "member") {
        echo "You have basic member privileges.\n";
        if ($premium) {
            echo "As a premium member, you have access to additional features.\n";
        }
    } else {
        echo "You have guest privileges. Please sign up to access more features.\n";
    }
}

// Task 3: Notification Preferences (Switch)
$notificationPreference = "email";  // Options could be "email", "sms", "both", "none"

// Switch to display notification preference
switch ($notificationPreference) {
    case "email":
        echo "You will receive notifications via email.\n";
        break;
    case "sms":
        echo "You will receive notifications via SMS.\n";
        break;
    case "both":
        echo "You will receive notifications via both email and SMS.\n";
        break;
    case "none":
        echo "You have opted out of notifications.\n";
        break;
    default:
        echo "Invalid notification preference.\n";
        break;
}

?>
