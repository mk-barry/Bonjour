<!DOCTYPE html>
    
    <html lang="fr">
        
        <head>
            
            <meta http-equiv="content-type" content="text/html; charset=utf-8" />
            
            <title>
                Mon formulaire perso(Barry)
            </title>
            
            <meta charset="utf-8"/>
            
            <link rel="stylesheet" href="form.css" type="text/css" media="all" />
            
        </head>
        
        <body>
            
            <form action="form.php" method="post" accept-charset="utf-8">

            <fieldset >
                
                    <label for="nom">Nom</label> <br>
                        <input type="text" name="nom" id="nom" value="" placeholder="Veillez entrer votre nom" maxlength="35" required=""/>
                    
                    
                    <br /> 
                    <br />
                    
                    <label for="prenom">Prenom</label> <br>
                        <input type="text" name="prenom" id="prenom" value="" placeholder="Veuillez entrer vortre prenom ici" maxlength="20" required=""/>
                    
                    
                    <br />
                    <br />

                    <label for="photo">Photo</label> <br>
                        <input type="file" name="photo" id="photo">
                    </label>

                    <br>
                    <br>
                    
                    <label for="date">Date de naissance</label> <br>
                        <input type="date" name="date" id="date" value="" required=""/>
                    </label>
                    
                    <br />
                    <br />
                    
                    <label for="lieu">
                        Lieu de naissance</label> <br>
                        <input type="text" name="lieu" id="lieu" value="" placeholder="Exemple Douala" required=""/>
                    </label>
                    
                    <br />
                    <br />
                    
                    <label for="filiere">
                        Filière</label> <br>
                        <select name="filiere" id="filiere">
                            
                            <option value="GI">Genie informatique</option>
                            
                            <option value="GRT">Genie des reseaux et telecom</option>
                            
                            <option value="GBM">Genie biomedical</option>
                            
                            <option value="GEII">Genie electriqie et informatique industriel</option>
                            
                        </select>
                    </label> 
                    
                    <br />
                    <br />
                    
                    <label for="mat">Matricule</label> <br>
                    <input type="text" name="mat" id="mat" value="" placeholder="27P0" maxlength="8" required=""/>
                    </label>
                    
                    <br />
                    <br />
                    
                    <label for="password">Mot de passe</label> <br>
                    <input type="password" name="password" id="mot" value="" maxlength="8" required=""/>
                    </label>
                    
                    <br />
                    <br />
                    
                    <p>
                        
                        <h5 class="nb" >
                            NB : Veuillez verifier vos informations avant la validation.
                        </h5>
                        
                    </p>
                    
                    <br />
                    <br />
                    
                    <input type="submit" name="submit" id="submit" value="VALIDER MES INFORMATIONS" />
                    
                    <br />
                    <br />

                    </fieldset>
                    
            </form>
            
        </body>
        
            </html>