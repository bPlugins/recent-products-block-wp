import { produce } from "immer";
// Both give a new list. Changing the list itself would change the block's default, and WordPress saves no value that equals the default.
export const addArrItem = (arr, item) =>
  arr.includes(item) ? [...arr] : [...arr, item];
export const removeArrItem = (arr, item) => arr.filter((i) => i !== item);
export const filterSelected = (taxonomy, selected) =>
  taxonomy
    ?.map((tax) => tax.slug)
    ?.filter((tax) => selected.indexOf(tax) !== -1);


const ARRAY_KEYS = new Set([
  "shadow", // root shadow
  "shadows", // if you ever use this
]);

export function updateCustomData(state, nextValue, ...path) {
  return produce(state ?? {}, (draft) => {
    let cur = draft;

    for (let i = 0; i < path.length - 1; i++) {
      const key = path[i];

      // If current container is not an object/array, force it to object
      if (cur == null || (typeof cur !== "object" && !Array.isArray(cur))) {
        // this is rare, but keeps the tree consistent
        cur = {};
      }

      // Create missing node with correct type
      if (cur[key] == null) {
        cur[key] = ARRAY_KEYS.has(key) ? [] : {};
      } else {
        // If node exists but wrong type, normalize it
        if (ARRAY_KEYS.has(key) && !Array.isArray(cur[key])) cur[key] = [];
        if (!ARRAY_KEYS.has(key) && Array.isArray(cur[key])) cur[key] = {};
      }

      cur = cur[key];
    }

    const lastKey = path[path.length - 1];

    // Final assignment
    cur[lastKey] =
      typeof nextValue === "function" ? nextValue(cur[lastKey]) : nextValue;
  });
}

export const toolTipPresets = [
  {
    label: "Default",
    value: "default",
    img: "",
    height: "auto",
    width: "160px",
    isPro: false,
  },
  {
    label: "Theme-1",
    value: "themeOne",
    img: "",
    height: "auto",
    width: "160px",
    isPro: false,
  },
  {
    label: "Theme-2",
    value: "themeTwo",
    img: "",
    height: "auto",
    width: "160px",
    isPro: false,
  },
];
