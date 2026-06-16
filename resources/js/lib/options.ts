export const ageOptions = (min = 18, max = 100) => {
    const options = [];

    for (let i = min; i <= max; i++) {
        options.push(i);
    }

    return options;
};
