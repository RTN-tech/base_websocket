import {router, usePage} from "@inertiajs/vue3";
import { toRaw } from "vue";

export const reloadPage = (filters) => {
    router.get(
        usePage().url.split('?')[0],
        { ...filters },
        { preserveState: true, preserveScroll: true }
    );
}

export const getPageParams = () =>{

    const queryString = usePage().url.split('?');
        const params = new URLSearchParams(queryString.length>=2 ? queryString[1] : "");
        const paramsArray = {};

        for (const [key, value] of params.entries()) {
            paramsArray[key] = value;
        }

        return paramsArray;

}

// export const can = (privilege) => {
//     console.log("usePage().props.privileges?.keys", usePage().props.privileges?.keys)
//     return usePage().props.privileges?.keys?.includes(privilege);
// }

export const can = (privilege) => {
    if (usePage().props.auth.user.is_dna) return true

    const privileges = toRaw(usePage().props.privileges?.keys || []);
    return privileges.includes(privilege);
};
