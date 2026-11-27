class Registro {
    nombre
    apellido
    correo
    pw
    pw_confirm
    tipouser

    constructor(nombre, apellido, correo, pw, pw_confirm, tipouser) {
        this.nombre = nombre;
        this.apellido = apellido;
        this.correo = correo;
        this.pw = pw;
        this.pw_confirm = pw_confirm;
        this.tipouser = tipouser;
    
    }
    Mostrar(){
       console.log("Nombre: " + this.nombre);
        console.log("Apellido: " + this.apellido);
        console.log("Correo: " + this.correo);
        console.log("Password: " + this.pw);
        console.log("Password confirm: " + this.pw_confirm);
        console.log("Tipo User: " + this.tipouser);
    }
}