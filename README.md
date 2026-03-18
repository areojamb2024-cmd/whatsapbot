# whatsapbot
*you need to create an account on META FOR DEVELOPER for you able to verify your wehook.
Used by Meta (WhatsApp) to verify your webhook

webhook is use to get alerted when you receive a message or when a message's status has changed, you need to set up a Webhooks endpoint for your app. 
It checks if the hub_verify_token matche the $verify_token defined token.
If correct → returns hub_challenge

*handle the receiving incoming messages


sending messsage system
$token is the access Token that we get in the in meta for developer and it vaild for 24hour is temporary access token
  
$url is the api endpoint of message 
handle the cURL reguest
