<?php

try{
    $pdo = new PDO('mysql:host=localhost;dbname=mw07_olympio;charset=utf8','root','');
}catch(PDOException $e){
    die ('connexion à la base de données : ECHEC');
}

$req_type = $_SERVER['REQUEST_METHOD'];

if(isset($_SERVER['PATH_INFO'])){
    $cheminURL =  $_SERVER['PATH_INFO'];
    $cheminURL_tableau = explode('/',$cheminURL);
}

if($req_type == 'POST'){
    $donneesVolJSON = file_get_contents("php://input");
    $donneesVolArray = json_decode($donneesVolJSON,true);

    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

    $nom = $donneesVolArray['nom'];
    $req = "SELECT IDutilisateur from utilisateur WHERE nom=?";
    $reqpreparer = $pdo->prepare($req);
    $reqpreparer->bindParam(1, $nom);
    $reqpreparer->execute();
    $reponse = $reqpreparer->fetchAll(PDO::FETCH_ASSOC);

    if(empty($reponse)){
        $req = "INSERT INTO `utilisateur`( `nom`) VALUES(?)";
        $reqpreparer = $pdo->prepare($req);
        $reqpreparer->bindParam(1, $nom);
        $reqpreparer->execute();
        $idutilisateur = $pdo->lastInsertID();
    }else{
        $idutilisateur = $reponse[0]['IDutilisateur'];
    }

    print("ID utilisateur : ".$idutilisateur."\n");

    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

    $drone = $donneesVolArray['numero'];
    $req = "SELECT iddrone from drone WHERE refDrone=?";
    $reqpreparer = $pdo->prepare($req);
    $reqpreparer->bindParam(1, $drone);
    $reqpreparer->execute();
    $reponse = $reqpreparer->fetchAll(PDO::FETCH_ASSOC);

    if(empty($reponse)){
        $req = "INSERT INTO `drone`( `refDrone`) VALUES(?)";
        $reqpreparer = $pdo->prepare($req);
        $reqpreparer->bindParam(1, $drone);
        $reqpreparer->execute();
        $iddrone = $pdo->lastInsertID();
    }else{
        $iddrone = $reponse[0]['iddrone'];
    }

    print("ID drone : ".$iddrone."\n");

    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

    $time = $donneesVolArray['time'];

    $time = date("Y-m-d h:i:s", $time);

    $req = "SELECT idvol from vol WHERE idutilisateur=? AND dateVol=? AND iddrone=?";
    $reqpreparer = $pdo->prepare($req);
    $reqpreparer->bindParam(1, $idutilisateur);
    $reqpreparer->bindParam(2, $time);
    $reqpreparer->bindParam(3, $iddrone);
    $reqpreparer->execute();
    $reponse = $reqpreparer->fetchAll(PDO::FETCH_ASSOC);
    if(empty($reponse)){
        $req = "INSERT INTO `vol`( `idutilisateur`,`dateVol`,`iddrone`) VALUES(?,?,?)";
        $reqpreparer = $pdo->prepare($req);
        $reqpreparer->bindParam(1, $idutilisateur);
        $reqpreparer->bindParam(2, $time);
        $reqpreparer->bindParam(3, $iddrone);
        $reqpreparer->execute();
        $idvol = $pdo->lastInsertID();
    }else{
        $idvol = $reponse[0]['idvol'];
    }

    print("ID vol : ".$idvol."\r\r");

    for($i=0;$i<count($donneesVolArray['etats']);$i++){
        $req = "INSERT INTO `etat`(`idvol`, `pitch`, `roll`, `yaw`, `vgx`, `vgy`, `vgz`, `templ`, `temph`, `tof`, `h`, `bat`, `baro`, `time`, `agx`, `agy`, `agz`) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
        $reqpreparer = $pdo->prepare($req);
        $reqpreparer->bindParam(1, $idvol);
        $reqpreparer->bindParam(2, $donneesVolArray['etats'][$i]['pitch']);
        $reqpreparer->bindParam(3, $donneesVolArray['etats'][$i]['roll']);
        $reqpreparer->bindParam(4, $donneesVolArray['etats'][$i]['yaw']);
        $reqpreparer->bindParam(5, $donneesVolArray['etats'][$i]['vgx']);
        $reqpreparer->bindParam(6, $donneesVolArray['etats'][$i]['vgy']);
        $reqpreparer->bindParam(7, $donneesVolArray['etats'][$i]['vgz']);
        $reqpreparer->bindParam(8, $donneesVolArray['etats'][$i]['templ']);
        $reqpreparer->bindParam(9, $donneesVolArray['etats'][$i]['temph']);
        $reqpreparer->bindParam(10, $donneesVolArray['etats'][$i]['tof']);
        $reqpreparer->bindParam(11, $donneesVolArray['etats'][$i]['h']);
        $reqpreparer->bindParam(12, $donneesVolArray['etats'][$i]['bat']);
        $reqpreparer->bindParam(13, $donneesVolArray['etats'][$i]['baro']);
        $reqpreparer->bindParam(14, $donneesVolArray['etats'][$i]['time']);
        $reqpreparer->bindParam(15, $donneesVolArray['etats'][$i]['agx']);
        $reqpreparer->bindParam(16, $donneesVolArray['etats'][$i]['agy']);
        $reqpreparer->bindParam(17, $donneesVolArray['etats'][$i]['agz']);
        $reqpreparer->execute();
        $idetat = $pdo->lastInsertID();

        print("ID etat : ".$idetat."\r");
    }
}

?>