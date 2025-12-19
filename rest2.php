<?php

$req_type=$_SERVER['REQUEST_METHOD']; 

if(isset($_SERVER['PATH_INFO'])){
    $cheminURL =  $_SERVER['PATH_INFO'];
    $cheminURL_tableau = explode('/',$cheminURL);
}

if ($req_type=="POST"){

    $donnees = file_get_contents("php://input");
    $donnees_json = json_decode($donnees,true);  
    $nb = count($donnees_json["trajectoire"]);

    if($cheminURL_tableau[1]=="drone"){  

    $ip = "192.168.10.1";
    $port = "8889";

    $sock = socket_create(AF_INET,SOCK_DGRAM,0);

    if (!$sock) {
        die('{"reponse":"Impossible de se connecter au drone"}');
    }
 
    for($i=1 ; $i<$nb ; $i++)
    {    
        $lionel = $donnees_json["trajectoire"][$i] ;

        socket_sendto($sock, $lionel, strlen($lionel), 0, $ip, $port);

        socket_recvfrom($sock, $buf, 2048, 0, $ip, $port);
    }
    print_r('{"reponse":"ok"}');
    socket_close($sock);   


    }
    if($cheminURL_tableau[1]=="simu"){ 

        $ip = "127.0.0.1";
        $port = "8889";

        $sock = socket_create(AF_INET,SOCK_DGRAM,0);

        if (!$sock) {
            die('{"reponse":"Impossible de se connecter au drone"}');
        }
    
        for($i=0 ; $i<$nb ; $i++)
        {    
            $lionel = $donnees_json["trajectoire"][$i] ;

            socket_sendto($sock, $lionel, strlen($lionel), 0, $ip, $port);

            sleep(1);
        }
        print_r('{"reponse":"ok"}');
        socket_close($sock);     
    }

}