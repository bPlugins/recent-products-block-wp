import { useEffect, useMemo, useRef, useState } from "react";
import { __ } from "@wordpress/i18n";
import { useDispatch, withSelect } from "@wordpress/data";
import { store as coreStore } from "@wordpress/core-data";
import { Disabled, Spinner } from "@wordpress/components";
import apiFetch from "@wordpress/api-fetch";

import { tabController } from "../../../../bpl-tools/utils/functions";

import Settings from "./Settings/Settings";
import { store as blockEditorStore, useBlockProps } from "@wordpress/block-editor";
import ClipBoard from "./Settings/ClipBoard";
import { getFontImports } from "../../utils/googleFonts";
import { addArrItem } from "../../utils/functions";

/**
 * Remove empty / default-ish values to reduce payload size.
 * This is optional but strongly recommended.
 */
const pruneEmpty = (value) => {
  if (value === null || value === undefined) return undefined;

  // Keep booleans/numbers
  if (typeof value === "boolean" || typeof value === "number") return value;

  // Remove empty strings
  if (typeof value === "string") return value.trim() === "" ? undefined : value;

  // Arrays
  if (Array.isArray(value)) {
    const arr = value
      .map(pruneEmpty)
      .filter((v) => v !== undefined && v !== null);
    return arr.length ? arr : undefined;
  }

  // Objects
  if (typeof value === "object") {
    const out = {};
    Object.keys(value).forEach((k) => {
      const v = pruneEmpty(value[k]);
      if (v !== undefined) out[k] = v;
    });
    return Object.keys(out).length ? out : undefined;
  }

  return value;
};

const PostServerSideRender = ({
  block,
  attributes,
  LoadingResponsePlaceholder,
}) => {
  const [rendered, setRendered] = useState("");
  const [isLoading, setIsLoading] = useState(true);
  const [errorMsg, setErrorMsg] = useState("");

  // Optional: prune to shrink payload (helps performance and avoids huge requests)
  const cleanAttributes = useMemo(() => {
    // The Customizer adds keys such as __internalWidgetId, which the preview request does not accept.
    const own = Object.fromEntries(
      Object.entries(attributes).filter(([key]) => !key.startsWith("__internal")),
    );
    const pruned = pruneEmpty(own);
    // If everything was pruned (unlikely), keep original
    return pruned && typeof pruned === "object" ? pruned : own;
  }, [attributes]);

  useEffect(() => {
    let alive = true;

    setIsLoading(true);
    setErrorMsg("");

    apiFetch({
      path: `/wp/v2/block-renderer/${block}?context=edit`,
      method: "POST",
      data: {
        attributes: cleanAttributes,
      },
    })
      .then((res) => {
        if (!alive) return;
        setRendered(res?.rendered ?? "");
        setIsLoading(false);
      })
      .catch((err) => {
        if (!alive) return;

        // This catches 414, 500, HTML responses, etc.
        setRendered("");
        setIsLoading(false);

        const msg =
          err?.message ||
          __(
            "Error loading block preview. Please check console/server logs.",
            "recent-products-block",
          );

        setErrorMsg(msg);
      });

    return () => {
      alive = false;
    };
  }, [block, cleanAttributes]);

  const Placeholder = LoadingResponsePlaceholder;

  return (
    <Placeholder showLoader={isLoading}>
      {errorMsg ? (
        <div className="wrpbError">
          <strong>{__("Error:", "recent-products-block")}</strong> {errorMsg}
        </div>
      ) : (
        <div dangerouslySetInnerHTML={{ __html: rendered }} />
      )}
    </Placeholder>
  );
};

const Edit = (props) => {
  const {
    name,
    attributes,
    setAttributes,
    clientId,
    isSelected,
    allCategories,
    deviceDetect,
    CPTType,
    currentPostId,
  } = props || {};


  const shortcode = `[wrpb id=${currentPostId}]`;

  useEffect(() => {
    clientId && setAttributes({ cId: clientId.substring(0, 10) });
  }, [clientId]);

  const { align, appliedControls } = attributes;
  const wasFull = useRef(align === "full");
  const { __unstableMarkNextChangeAsNotPersistent: joinUndoStep } =
    useDispatch(blockEditorStore);

  useEffect(() => {
    if (align === undefined) {
      // "None" in the toolbar removes the value, and WordPress then uses the default "wide" again. So save "none".
      joinUndoStep?.();
      setAttributes({ align: "none" });
    } else if (
      align === "full" &&
      !wasFull.current &&
      !appliedControls.includes("align")
    ) {
      // Full width reaches the edge of the page for blocks set to it from now on (setControl in Settings.js).
      joinUndoStep?.();
      setAttributes({ appliedControls: addArrItem(appliedControls, "align") });
    }
  }, [align]);

  useEffect(() => tabController(), [isSelected]);

  const fontImports = getFontImports(attributes);

  return (
    <div {...useBlockProps({ draggable: false })}>
      {fontImports && <style>{fontImports}</style>}
      <Settings
        attributes={attributes}
        device={deviceDetect}
        setAttributes={setAttributes}
        allCategories={allCategories}
      />
      {CPTType === "wrpb" && <ClipBoard shortcode={shortcode} />}

      <Disabled>
        <PostServerSideRender
          block={name}
          attributes={attributes}
          LoadingResponsePlaceholder={Loading}
        />
      </Disabled>

    </div>
  );
};

export default withSelect((select) => {
  // The Widgets editor and the Customizer have no post, so "core/editor" may be missing there.
  const editor = select("core/editor");
  const core = select(coreStore);

  const deviceDetect = editor?.getDeviceType?.()?.toLowerCase() || "desktop";
  const CPTType = editor?.getCurrentPostType?.();
  const currentPostId = editor?.getCurrentPostId?.();

  const allCategories = core.getEntityRecords("taxonomy", "product_cat", {
    per_page: -1,
    // Contributors and Authors may not read categories in the default "edit" context.
    context: "view",
  });

  return {
    allCategories,
    deviceDetect,
    CPTType,
    currentPostId,
  };
})(Edit);

const Loading = ({ children, showLoader }) => (
  <div className={`wrpbLoader ${showLoader ? "wrpbShowLoader" : ""}`}>
    {showLoader && (
      <h3 className="wrpbLoading">
        <Spinner /> {__("Loading...", "recent-products-block")}
      </h3>
    )}
    {children}
  </div>
);
