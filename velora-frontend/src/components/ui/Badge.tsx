import React, { HTMLAttributes } from "react";
import { cn } from "../../lib/utils";

export interface BadgeProps extends HTMLAttributes<HTMLSpanElement> {
  variant?: "primary" | "secondary" | "outline" | "gold" | "danger" | "success";
}

export default function Badge({ className, variant = "primary", ...props }: BadgeProps) {
  return (
    <span
      className={cn(
        "inline-flex items-center px-2.5 py-0.5 text-[10px] font-semibold uppercase tracking-wider",
        {
          "bg-burgundy text-white": variant === "primary",
          "bg-charcoal text-white": variant === "secondary",
          "border border-burgundy text-burgundy bg-transparent": variant === "outline",
          "bg-gold text-charcoal": variant === "gold",
          "bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400": variant === "danger",
          "bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400": variant === "success",
        },
        className
      )}
      {...props}
    />
  );
}
