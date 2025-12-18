axios.get("https://jsonplaceholder.typicode.com/users")
 .then((response)=>{
    console.log(response)
    const data= response.data;
    console.log (data)
   
    data.forEach((user) => {
        
        const li = document.createElement("li")
        li.textContent=`${user.name}-${user.email}`;
        document.querySelector(".userlist").appendChild(li)
    });
 })
 .catch((error)=>{
    console.log(error)
 })
 


// let users=["David","James","Esther","Samson","Mark","Solomon","Grace","Joy","Ella","John"];
// for (let u = 0; u <users.length; u++) {
//     console.log(users[u]);
    
// }