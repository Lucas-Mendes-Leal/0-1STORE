const menup = document.querySelector (".menup");
const menuSecreto = document.querySelector (".menuSecreto");
const perfil = document.querySelector (".riot");

const burguer = document.querySelector (".burguer");
const linha1 = document.querySelector ("#linha1");
const linha2 = document.querySelector ("#linha2");
const linha3 = document.querySelector ("#linha3");
const searchbox = document.querySelector (".searchbox");
var controle = 0;


perfil.addEventListener('click',()=>{
        menuSecreto.classList.toggle('menuSecreto-active');
        console.log("teste");
});
burguer.addEventListener('click',()=>{
        menup.classList.toggle('menup-active');
        linha1.classList.toggle('linha1-active');
        linha2.classList.toggle('linha2-active');
        linha3.classList.toggle('linha3-active');
        searchbox.classList.toggle('searchbox-active');
        console.log("teste");
})