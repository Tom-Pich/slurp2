import { roll } from "./dice-utilities.js";

// return the result of the get/post fetch query (url) with the given optional FormData (data) as decoded JSON
export async function fetchResult(url, data = null) {
    const params = data ? { method: "post", body: data } : { method: "get" };
    const response = await fetch(url, params);
    if (!response.ok) throw new Error(response.status);
    return (await response.json()).data;
}

// get a random localisation for a hit
export async function getLocalisation() {
    const data = new FormData();
    data.append("roll", roll("3d").result);
    return fetchResult("/api/localisation-table", data);
}

// get the raw damages string (ex: "T.1d+2/B.1d") from a strength and a weapon notes string
export async function fetchWeaponDamages(strength, notes, hands = null) {
    const data = new FormData();
    data.append("for", strength);
    data.append("notes", notes);
    if (hands !== null) data.append("mains", hands);
    const { damages } = await fetchResult("/api/weapon-damages", data);
    return damages;
}

// get a damage expression without its type prefix (B., T. or P.) from a strength, a code and a hands mode
export async function fetchDamageExpression(strength, code, hands) {
    if (!parseInt(strength) || !code) return null;
    const damages = await fetchWeaponDamages(strength, "B." + code, hands);
    return /^[BTP]\./.test(damages) ? damages.slice(2) : "?";
}