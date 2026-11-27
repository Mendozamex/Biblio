class Usuario {
    email
    pw
    constructor(email, pw) {
        this.email = email;
        this.pw = pw;
        
    }
    login(){
        if(this.email == 'admin@admin.com' && this.pw == '123'){
            alert('Bienvenido: ' + this.email)
            window.location.href ='../vista/Dashboard.php'
        }else{
            alert('Datos incorrecto, revisa tu correo o password')
            window.location.href = '../index.php'
        }

    }
    verinformacion(){
        //console.log('Tu correo es: ', this.email)
       // console.log('TU contraseña escrita es ', this.pw)
        alert('Datos enviados correctamente')

    }

}