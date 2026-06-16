export const validateRegistrationForm = (formFields) => {
    let errorMessage = '';
    const requiredFields = ['name', 'email', 'age', 'password', 'password_confirmation'];

    const hasEmpty = Object.keys(formFields)?.some((inputFieldKey) => {
        const has = requiredFields.includes(inputFieldKey)
            ? formFields[inputFieldKey] == ''
            : false;

        return has;
    });

    if (hasEmpty) {
        return (errorMessage = 'Please fill in required fields.');
    }

    return errorMessage;
};

export const registrationFormFields = () => {
    const step1 = ['age', 'bio'];
    const step2 = ['profile_image'];
    const step3 = ['name', 'email', 'password', 'password_confirmation'];

    return {
        step1,
        step2,
        step3,
    };
};
