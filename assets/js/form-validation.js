export function validateForm(formId){
    const form = document.getElementById(formId);
    console.log("VALIDATION FORMULAIRE :", formId);
    if(!form){
        console.log("Formulaire introuvable :",formId);
        return;
    }console.log("ÉCOUTEUR SUBMIT INSTALLÉ :", formId);

    form.addEventListener('submit',function(event){
        console.log('SUBMIT DÉTECTÉ :', formId);
        let valid = true;
        const fields = form.querySelectorAll('input:not([type="radio"]),textarea,select');
        fields.forEach(field => {
console.log('CHAMP CONTRÔLÉ :', field.id, 'Valeur :', field.value);
            field.classList.remove('is-invalid');
            let oldMessage = field.nextElementSibling;

            while(oldMessage && oldMessage.classList.contains('validation-message')){
                const nextMessage = oldMessage.nextElementSibling;
                oldMessage.remove();
                oldMessage = nextMessage;
            }

            if(field.required && !field.value.trim()) {
console.log('CHAMP INVALIDE :', field.id);
                valid = false;
                field.classList.add('is-invalid');
                const message = document.createElement('div');
                message.classList.add('validation-message','text-danger');
                const label = form.querySelector(`label[for="${field.id}"]`);
                message.textContent = label
                ?`Veuillez renseigner ${label.textContent.trim()}.`
                :`Veuillez renseigner ce champ.`;
                console.log('AVANT INSERTION :', field.id, message.textContent);

field.insertAdjacentElement('afterend',message);

console.log('APRÈS INSERTION :', field.id, field.nextElementSibling?.outerHTML);
            }else{
                field.classList.remove('is-invalid');
            }
        });
        const radioGroups = form.querySelectorAll('input[type="radio"][required]');
        const groups ={};
        radioGroups.forEach(radio =>{
            if(!groups[radio.name]){
                groups[radio.name] = [];
            }
            groups[radio.name].push(radio);
        });
        Object.values(groups).forEach(group =>{
            const checked = group.some(radio =>radio.checked);
            if(!checked){
                valid = false;
                group.forEach(radio =>{
                    radio.classList.add('is-invalid');
                })

            }else{
                group.forEach(radio =>{
                    radio.classList.remove('is-invalid')

                });
            }
        });
        if(!valid){
            event.preventDefault();
        }
    });
}
