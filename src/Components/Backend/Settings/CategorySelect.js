import { useEffect, useRef, useState } from "react";
import { __, sprintf } from "@wordpress/i18n";

import "./CategorySelect.scss";

// "Café" is found by typing "cafe".
const plain = (text) =>
  String(text)
    .toLowerCase()
    .normalize("NFD")
    .replace(/[\u0300-\u036f]/g, "");

/**
 * Multiple select with a search box, for the product categories.
 *
 * @props value    Selected option values (Array)
 * @props onChange Receives the new values; only called when the user adds or removes one (Function)
 * @props options  [{ label, value }] (Array)
 */
const CategorySelect = ({ value, onChange, options }) => {
  const selected = value || [];
  const list = options || [];

  const [isOpen, setIsOpen] = useState(false);
  const [search, setSearch] = useState("");
  const [active, setActive] = useState(-1);
  const wrapper = useRef(null);
  const input = useRef(null);

  const shown = list.filter((option) =>
    plain(option.label).startsWith(plain(search)),
  );
  const choices = shown.filter((option) => !selected.includes(option.value));

  const close = () => {
    setIsOpen(false);
    setSearch("");
    setActive(-1);
  };

  useEffect(() => {
    if (!isOpen) return undefined;

    input.current?.focus();

    const doc = wrapper.current.ownerDocument;
    const onOutsideClick = (event) => {
      if (!wrapper.current?.contains(event.target)) close();
    };

    doc.addEventListener("click", onOutsideClick);
    return () => doc.removeEventListener("click", onOutsideClick);
  }, [isOpen]);

  const add = (option) => {
    if (selected.includes(option.value)) return;
    onChange([...selected, option.value]);
    close();
  };

  const remove = (event, option) => {
    event.stopPropagation();
    onChange(selected.filter((item) => item !== option.value));
    close();
  };

  const onWrapperKeyDown = (event) => {
    if (event.target !== wrapper.current) return;

    if (["Enter", " ", "ArrowDown"].includes(event.key)) {
      event.preventDefault();
      setIsOpen(true);
    }
  };

  const onInputKeyDown = (event) => {
    if (event.key === "ArrowDown" || event.key === "ArrowUp") {
      event.preventDefault();
      const step = event.key === "ArrowDown" ? 1 : -1;
      setActive(Math.max(0, Math.min(choices.length - 1, active + step)));
    } else if (event.key === "Enter") {
      event.preventDefault();
      if (choices[active]) add(choices[active]);
    } else if (event.key === "Escape") {
      event.preventDefault();
      event.stopPropagation();
      close();
      wrapper.current.focus();
    } else if (event.key === "Tab") {
      close();
    }
  };

  return (
    <div>
      <div
        ref={wrapper}
        className={`wrpbCategorySelect ${isOpen ? "wrpbIsOpen" : ""}`}
        role="group"
        aria-label={__("Select Categories:", "recent-products-block")}
        tabIndex={0}
        onClick={() => (isOpen ? close() : setIsOpen(true))}
        onKeyDown={onWrapperKeyDown}
      >
        <span>
          {selected
            .map((item) => list.find((option) => option.value === item))
            .filter(Boolean)
            .map((option) => (
              <span key={option.value} className="wrpbCategoryTag">
                {option.label}
                <i
                  className="wrpbCategoryRemove"
                  role="button"
                  tabIndex={0}
                  aria-label={sprintf(
                    /* translators: %s: Category name. */
                    __("Remove %s", "recent-products-block"),
                    option.label,
                  )}
                  onClick={(event) => remove(event, option)}
                  onKeyDown={(event) => {
                    if (event.key === "Enter" || event.key === " ") {
                      event.preventDefault();
                      remove(event, option);
                    }
                  }}
                />
              </span>
            ))}
        </span>

        <div className="wrpbCategoryOptions">
          <input
            ref={input}
            type="text"
            className="wrpbCategorySearch"
            aria-label={__("Search categories", "recent-products-block")}
            value={search}
            onClick={(event) => event.stopPropagation()}
            onChange={(event) => {
              setSearch(event.target.value);
              setActive(-1);
            }}
            onKeyDown={onInputKeyDown}
          />

          {shown.map((option) => {
            const isSelected = selected.includes(option.value);

            return (
              <div
                key={option.value}
                ref={(el) => {
                  if (el && choices[active] === option)
                    el.scrollIntoView({ block: "nearest" });
                }}
                className={`wrpbCategoryOption ${isSelected ? "wrpbIsSelected" : ""} ${choices[active] === option ? "wrpbIsActive" : ""}`}
                role="option"
                aria-selected={isSelected}
                onClick={(event) => {
                  event.stopPropagation();
                  add(option);
                }}
              >
                {option.label}
              </div>
            );
          })}
        </div>
      </div>
    </div>
  );
};

export default CategorySelect;
