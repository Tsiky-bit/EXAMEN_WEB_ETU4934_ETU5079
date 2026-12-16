const employeeJson = '[{"name":"Jean","age":89},{"name":"Mark","age":40}]';


const employeeJsonData = JSON.parse(employeeJson);
const infos = document.getElementById("infos");
console.log(employeeJsonData[0].name);
infos.innerHtml=employeeJsonData[0].name

const tr = document.createElement("tr");

const td1 = document.createAttribute("td");
td1.textContent=1
tr.appendChild(td1);

const td1 = document.createAttribute("td");
td1.textContent=1
tr.appendChild(td1);

const td3 = document.createAttribute("td");
td1.textContent=1
tr.appendChild(td1);