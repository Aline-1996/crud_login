// firebase-config.js - EXEMPLO CORRETO (com valores substituídos)

const firebaseConfig = {
    apiKey: "AIzaSyD-aBcDeFgH...", // <--- CHAVE REAL
    authDomain: "oficina-app-1234.firebaseapp.com", // <--- DOMÍNIO REAL
    projectId: "oficina-app-1234",
    storageBucket: "oficina-app-1234.appspot.com",
    messagingSenderId: "1234567890",
    appId: "1:1234567890:web:abcdef"
};

// Inicializa o Firebase
const app = firebase.initializeApp(firebaseConfig);

// Exporta os serviços que você vai usar
const auth = firebase.auth(); // USADO NO auth.js
const db = firebase.firestore(); // USADO NO customers/vehicles/orders.js
const storage = firebase.storage();