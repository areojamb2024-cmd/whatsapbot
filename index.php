<?php
$verify_token = "joseph8131";
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['hub_challenge'])) {
    if ($_GET['hub_verify_token'] == $verify_token) {
        echo $_GET['hub_challenge'];
        exit;
    }
}

        //   receiving message request
$input = json_decode(file_get_contents('php://input'), true);

        // handle incoming message
if (isset($input['entry'][0]['changes'][0]['value']['messages'][0])) {
    $message = $input['entry'][0]['changes'][0]['value']['messages'][0];
    $from = $message['from']; 
    $text = isset($message['text']['body']) ? $message['text']['body'] : '';
    $user_message = strtolower($text);

    if (str_contains($user_message, "hi")|| str_contains($user_message, "hello" )) {
        send_whatsapp_message($from, "Hello and welcome to the official channel for Buggybillions and BugGy HuB🤗. We are excited to help you grow whether you are here to learn high demand skills at our tech training center or looking for a professional workspace to boost your productivity👨💻.
        Kindly save our number with Buggybillions and tell us your name so we can do the same here
        Tell us how we can assist you today. We will get back to you shortly😊
        .");
    } elseif (str_contains($user_message, "mobile")) {
        send_whatsapp_message($from, "Mobile Application Development
        Learn to build functional mobile apps for Android and iOS. Gain hands-on skills in app structure, interface design, state management, API integration, and deployment. Build real projects that prepare you for internships, freelance work, or a career in mobile development.");
    } elseif (str_contains($user_message, "web")) {
        send_whatsapp_message($from,"Web Application Development
        This is divided into the following two courses

       Frontend Development
       Learn to build what users see and interact with. Gain hands-on skills in responsive layouts, clean user interfaces, and smooth user experiences. Build projects that showcase your design and interaction skills.

       Fullstack Development
       Learn both the frontend and backend to build complete web applications. Gain practical skills in server logic, databases, authentication, and connecting apps to data while creating real-world functional projects.");
    } elseif (str_contains($user_message, "product design")) {
        send_whatsapp_message($from , "Product Design
        Learn to create digital products that are user friendly and visually appealing. Gain hands-on skills in user research, wireframing, prototyping, and interface design. Build real projects, solve problems, and create a strong portfolio that prepares you for a career in UI/UX design.");
    } elseif (str_contains($user_message, "sent")){
        send_whatsapp_message($from, "Thank you for your business! We look forward to working with you again." );
    }elseif((str_contains($user_message, "okay"))) {
        send_whatsapp_message($from, "you are welcome");
    }elseif((str_contains($user_message, "morning"))) {
        send_whatsapp_message($from, "morning");
    }elseif((str_contains($user_message, "afternoon"))) {
        send_whatsapp_message($from, "Good afternoon");
    }elseif((str_contains($user_message, "okay"))) {
        send_whatsapp_message($from, "you are welcome");
    }elseif(strlen($text) > 2 && strlen($text) < 10 && $user_message != "hi") {
        send_whatsapp_message($from, "your contact saved");
    }else{
        send_whatsapp_message($from, "I can't reply to this kind of message");
    }
}


            //  sending message system
function send_whatsapp_message($to, $text) {
    $token = "EAAmFuzFETDEBQziGpBlwktCKlZCsyYUZCyusJoKwQ9y0Rk8OB3FSZBsUROMCLM1CcHnTL39cTdKUcQFEe0z7s2Rkt5AEBSyLWTV05B4BTEX3YRGLWUCYFbRS46qvB3pyOgvdDVi2zWQydsx1QionjHZAZBxLKbmMXxQWzdqBiVrEImmuM04ejhnlttOCQ7ZAPIo7VSOF8ROHVjIyZBxwpnrRFU9zkxxSwbDsg4nYNuUAG8HbRRmOtxGeV1wXWSPbLMMHgtXhjoQ6QeUM9FOmBlbbgMEY73w1BoKMAZDZD";
    // 1024942080704695
    $phone_number_id = 1011933268664966;
    $url = "https://graph.facebook.com/v21.0/$phone_number_id/messages";

    $data = [
        "messaging_product" => "whatsapp", 
        "to" => $to,
        "type" => "text",
        "text" => ["body" => $text]
    ];


        //    cURL request
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer $token",
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $response = curl_exec($ch);
    
   
    file_put_contents("error_log.txt", $response);
    
    curl_close($ch);
}

?>